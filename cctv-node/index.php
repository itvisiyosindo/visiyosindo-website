<?php
/**
 * Standalone CCTV Node (PHP 7.2+, tanpa framework/Composer/database).
 * Entry point HTTP API & CLI cron untuk live FTP snapshot + arsip 7 hari.
 */

date_default_timezone_set('Asia/Jakarta');

if (!defined('CCTV_NODE_CONFIG')) {
    $defaultConfig = __DIR__ . '/config.php';
    if (is_file($defaultConfig)) {
        require_once $defaultConfig;
    }
} elseif (is_file(CCTV_NODE_CONFIG)) {
    require_once CCTV_NODE_CONFIG;
}

if (!defined('ALLOWED_ORIGIN')) {
    define('ALLOWED_ORIGIN', 'https://office.visiyosindo.id');
}
if (!defined('SNAP_DIR')) {
    define('SNAP_DIR', __DIR__ . '/snap');
}
if (!defined('ARCHIVE_INTERVAL_SEC')) {
    define('ARCHIVE_INTERVAL_SEC', 300);
}
if (!defined('ARCHIVE_MAX_DAYS')) {
    define('ARCHIVE_MAX_DAYS', 7);
}
if (!defined('ARCHIVE_MAX_MB')) {
    define('ARCHIVE_MAX_MB', 1500);
}

function cctv_ensure_snap_dir($snapDir)
{
    $base = rtrim($snapDir, '/\\');
    if (!is_dir($base)) {
        @mkdir($base, 0755, true);
    }
    if (!is_dir($base)) {
        return;
    }

    $htaccess = $base . '/.htaccess';
    if (!is_file($htaccess)) {
        $rules = "Options -Indexes\n"
            . "<IfModule mod_authz_core.c>\n"
            . "    Require all denied\n"
            . "</IfModule>\n"
            . "<IfModule !mod_authz_core.c>\n"
            . "    Order allow,deny\n"
            . "    Deny from all\n"
            . "</IfModule>\n";
        @file_put_contents($htaccess, $rules, LOCK_EX);
    }

    $defaultFolders = array('lt1', 'lt2', 'lt3', 'gudang', 'yogya');
    foreach ($defaultFolders as $sub) {
        $subDir = $base . '/' . $sub;
        if (!is_dir($subDir)) {
            @mkdir($subDir, 0755, true);
        }
    }
}

function cctv_valid_folder($folder)
{
    return is_string($folder)
        && $folder !== '_archive'
        && preg_match('/^[a-zA-Z0-9_-]{1,60}$/', $folder) === 1;
}

function cctv_valid_channel($raw)
{
    if (is_int($raw)) {
        return ($raw >= 1 && $raw <= 64) ? $raw : null;
    }
    if (!is_string($raw) || preg_match('/^[1-9][0-9]*$/', $raw) !== 1) {
        return null;
    }
    $ch = (int) $raw;
    return ($ch >= 1 && $ch <= 64) ? $ch : null;
}

function cctv_valid_date($date)
{
    if (!is_string($date) || preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) !== 1) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function cctv_valid_ts($raw)
{
    if (is_int($raw)) {
        return $raw > 0 ? $raw : null;
    }
    if (!is_string($raw) || preg_match('/^[1-9][0-9]*$/', $raw) !== 1) {
        return null;
    }
    $ts = (int) $raw;
    return $ts > 0 ? $ts : null;
}

function cctv_sign_token($folder, $ch, $exp, $secret)
{
    return hash_hmac('sha256', $folder . '|' . $ch . '|' . $exp, $secret);
}

function cctv_verify_hmac($folder, $chRaw, $expRaw, $sig, $secret, $now = null)
{
    if (!is_string($secret) || $secret === '' || !is_string($sig) || $sig === '') {
        return false;
    }
    if (!cctv_valid_folder($folder)) {
        return false;
    }
    $ch = cctv_valid_channel($chRaw);
    if ($ch === null) {
        return false;
    }
    $exp = cctv_valid_ts($expRaw);
    if ($exp === null) {
        return false;
    }
    $now = $now === null ? time() : (int) $now;
    if ($exp < $now) {
        return false;
    }
    $expected = cctv_sign_token($folder, $ch, $exp, $secret);
    return hash_equals($expected, $sig);
}

function extractChannelFromPath($relPath)
{
    $norm = ltrim(str_replace('\\', '/', (string) $relPath), '/');
    if ($norm === '') {
        return null;
    }

    // 1) Format Dahua: .../<YYYY-MM-DD|YYYYMMDD>/<001|1>/jpg/<HH>/<file>.jpg
    if (preg_match('#(?:^|/)(?:\d{4}-\d{2}-\d{2}|\d{8})/0*([1-9]\d?)/jpg/\d{1,2}/.+$#i', $norm, $m)) {
        $ch = (int) $m[1];
        if ($ch >= 1 && $ch <= 64) {
            return $ch;
        }
    }

    $segments = explode('/', $norm);
    $filename = array_pop($segments);

    // 2) Folder eksplisit: ch1/, ch02/, cam3/, Camera 01/, Channel2/, D01/
    foreach ($segments as $seg) {
        if (preg_match('/^(?:channel|camera|ch|cam|d)[\s_-]*0*([1-9]\d?)$/i', $seg, $m)) {
            $ch = (int) $m[1];
            if ($ch >= 1 && $ch <= 64) {
                return $ch;
            }
        }
    }

    // 3) Nama file Dahua XVR/NVR & Hikvision: XVR_ch1_20261231110148_T.jpg, NVR_ch02_..., _01_20261228..., cam1.jpg
    if (preg_match('/(?:^|[_-])(?:channel|camera|ch|cam|d)[\s_-]*0*(\d{1,2})(?:[_.-]|$)/i', $filename, $m)) {
        $ch = (int) $m[1];
        if ($ch >= 1 && $ch <= 64) {
            return $ch;
        }
    }
    if (preg_match('/(?:^|_)0*([1-9]\d?)_\d{8}/', $filename, $m)) {
        $ch = (int) $m[1];
        if ($ch >= 1 && $ch <= 64) {
            return $ch;
        }
    }

    // 4) Fallback angka folder tepat sebelum segmen jpg/pic (bukan folder jam sesudahnya)
    $count = count($segments);
    for ($i = 1; $i < $count; $i++) {
        if (preg_match('/^(?:jpg|pic)$/i', $segments[$i])) {
            if (preg_match('/^0*([1-9]\d?)$/', $segments[$i - 1], $m)) {
                $ch = (int) $m[1];
                if ($ch >= 1 && $ch <= 64) {
                    return $ch;
                }
            }
        }
    }

    return null;
}

function cctv_extract_channel($relPath)
{
    return extractChannelFromPath($relPath);
}

function cctv_has_jpeg_header($path)
{
    $size = @filesize($path);
    if ($size === false || $size < 128) {
        return false;
    }
    $fp = @fopen($path, 'rb');
    if (!$fp) {
        return false;
    }
    $head = fread($fp, 2);
    fclose($fp);
    return $head === "\xFF\xD8";
}

function isCompleteJpeg($path)
{
    $size = @filesize($path);
    if ($size === false || $size < 128) {
        return false;
    }
    $fp = @fopen($path, 'rb');
    if (!$fp) {
        return false;
    }
    $head = fread($fp, 2);
    if ($head !== "\xFF\xD8") {
        fclose($fp);
        return false;
    }
    $tailLen = min(64, $size);
    if (fseek($fp, -$tailLen, SEEK_END) !== 0) {
        fclose($fp);
        return false;
    }
    $tail = fread($fp, $tailLen);
    fclose($fp);
    return is_string($tail) && strpos($tail, "\xFF\xD9") !== false;
}

function cctv_is_valid_jpeg($path)
{
    return isCompleteJpeg($path);
}

function cctv_scan_channel_jpegs($folderDir, $targetCh = null, $limit = 0)
{
    $candidates = array();
    if (!is_dir($folderDir)) {
        return $targetCh === null ? $candidates : array();
    }

    $baseLen = strlen(rtrim($folderDir, '/\\')) + 1;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folderDir, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($it as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $ext = strtolower($fileInfo->getExtension());
        if ($ext !== 'jpg' && $ext !== 'jpeg') {
            continue;
        }
        $fullPath = $fileInfo->getPathname();
        $relPath = str_replace('\\', '/', substr($fullPath, $baseLen));
        $ch = extractChannelFromPath($relPath);
        if ($ch === null || ($targetCh !== null && $ch !== $targetCh)) {
            continue;
        }
        $mtime = @$fileInfo->getMTime();
        if ($mtime === false) {
            continue;
        }
        $candidates[$ch][] = array(
            'path' => $fullPath,
            'rel' => $relPath,
            'mtime' => (int) $mtime,
        );
    }
    unset($it);

    // Sort dulu baru validasi header/footer JPEG agar cepat meski ada ribuan file
    $byChannel = array();
    foreach ($candidates as $ch => $items) {
        usort($items, function ($a, $b) {
            if ($b['mtime'] !== $a['mtime']) {
                return $b['mtime'] - $a['mtime'];
            }
            return strcmp($b['rel'], $a['rel']);
        });
        $valid = array();
        foreach ($items as $item) {
            if (!isCompleteJpeg($item['path'])) {
                continue;
            }
            $valid[] = $item;
            if ($limit > 0 && count($valid) >= $limit) {
                break;
            }
        }
        if (!empty($valid)) {
            $byChannel[$ch] = $valid;
        }
    }

    if ($targetCh !== null) {
        return isset($byChannel[$targetCh]) ? $byChannel[$targetCh] : array();
    }
    return $byChannel;
}

function findLatestSnapshot($folderDir, $ch, $now = null)
{
    $now = $now === null ? time() : (int) $now;
    if (!is_dir($folderDir)) {
        return null;
    }

    $candidates = array();
    $baseLen = strlen(rtrim($folderDir, '/\\')) + 1;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folderDir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $ext = strtolower($fileInfo->getExtension());
        if ($ext !== 'jpg' && $ext !== 'jpeg') {
            continue;
        }
        $fullPath = $fileInfo->getPathname();
        $relPath = str_replace('\\', '/', substr($fullPath, $baseLen));
        if (extractChannelFromPath($relPath) !== $ch) {
            continue;
        }
        $mtime = @$fileInfo->getMTime();
        if ($mtime === false) {
            continue;
        }
        $candidates[] = array(
            'path' => $fullPath,
            'rel' => $relPath,
            'mtime' => (int) $mtime,
        );
    }
    unset($it);

    if (empty($candidates)) {
        return null;
    }

    usort($candidates, function ($a, $b) {
        if ($b['mtime'] !== $a['mtime']) {
            return $b['mtime'] - $a['mtime'];
        }
        return strcmp($b['rel'], $a['rel']);
    });

    // Prioritas 1: JPEG lengkap dengan EOI (\xFF\xD9 di 64 byte terakhir)
    foreach ($candidates as $item) {
        if (isCompleteJpeg($item['path'])) {
            return $item;
        }
    }

    // Fallback: header \xFF\xD8, >= 128 byte, dan umur >= 2 detik (file selesai ditulis FTP)
    foreach ($candidates as $item) {
        if (($now - $item['mtime']) >= 2 && cctv_has_jpeg_header($item['path'])) {
            return $item;
        }
    }

    return null;
}

function cctv_read_idx($idxPath, $targetCh = null)
{
    $rows = array();
    if (!is_file($idxPath)) {
        return $rows;
    }
    $fp = @fopen($idxPath, 'rb');
    if (!$fp) {
        return $rows;
    }
    @flock($fp, LOCK_SH);
    while (($line = fgets($fp)) !== false) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = explode('|', $line);
        if (count($parts) !== 4) {
            continue;
        }
        $ts = (int) $parts[0];
        $ch = (int) $parts[1];
        $offset = (int) $parts[2];
        $len = (int) $parts[3];
        if ($ts <= 0 || $ch < 1 || $ch > 64 || $offset < 0 || $len <= 0) {
            continue;
        }
        if ($targetCh !== null && $ch !== $targetCh) {
            continue;
        }
        $rows[] = array(
            'ts' => $ts,
            'ch' => $ch,
            'offset' => $offset,
            'len' => $len,
        );
    }
    @flock($fp, LOCK_UN);
    fclose($fp);

    usort($rows, function ($a, $b) {
        return $a['ts'] - $b['ts'];
    });
    return $rows;
}

function cctv_archive_used_bytes($archiveRoot)
{
    if (!is_dir($archiveRoot)) {
        return 0;
    }
    $total = 0;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($archiveRoot, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $fileInfo) {
        if ($fileInfo->isFile()) {
            $size = @filesize($fileInfo->getPathname());
            if ($size !== false) {
                $total += $size;
            }
        }
    }
    return $total;
}

function cctv_compress_jpeg_for_archive($rawBytes)
{
    if (!extension_loaded('gd') || !function_exists('imagecreatefromstring') || !function_exists('imagejpeg')) {
        return $rawBytes;
    }
    $src = @imagecreatefromstring($rawBytes);
    if ($src === false) {
        return $rawBytes;
    }
    $w = imagesx($src);
    $h = imagesy($src);
    if ($w <= 0 || $h <= 0) {
        imagedestroy($src);
        return $rawBytes;
    }

    if ($w > 480) {
        $newW = 480;
        $newH = max(1, (int) round($h * (480 / $w)));
    } else {
        $newW = $w;
        $newH = $h;
    }

    $dst = imagecreatetruecolor($newW, $newH);
    if ($dst === false) {
        imagedestroy($src);
        return $rawBytes;
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
    ob_start();
    imagejpeg($dst, null, 55);
    $compressed = ob_get_clean();
    imagedestroy($dst);
    imagedestroy($src);

    if (is_string($compressed) && strlen($compressed) >= 128 && substr($compressed, 0, 2) === "\xFF\xD8") {
        return $compressed;
    }
    return $rawBytes;
}

function cctv_append_archive_frame($archiveRoot, $folder, $ch, $ts, $jpgPath, $intervalSec)
{
    $date = date('Y-m-d', $ts);
    $dir = rtrim($archiveRoot, '/\\') . '/' . $folder;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $idxPath = $dir . '/' . $date . '.idx';
    $packPath = $dir . '/' . $date . '.pack';

    $idxFp = @fopen($idxPath, 'c+b');
    if (!$idxFp) {
        return false;
    }
    if (!flock($idxFp, LOCK_EX)) {
        fclose($idxFp);
        return false;
    }

    $lastTs = null;
    rewind($idxFp);
    while (($line = fgets($idxFp)) !== false) {
        $parts = explode('|', trim($line));
        if (count($parts) === 4 && (int) $parts[1] === $ch) {
            $rowTs = (int) $parts[0];
            if ($lastTs === null || $rowTs > $lastTs) {
                $lastTs = $rowTs;
            }
        }
    }

    if ($lastTs !== null && ($ts <= $lastTs || ($ts - $lastTs) < $intervalSec)) {
        flock($idxFp, LOCK_UN);
        fclose($idxFp);
        return false;
    }

    $rawBytes = @file_get_contents($jpgPath);
    if ($rawBytes === false || strlen($rawBytes) < 128) {
        flock($idxFp, LOCK_UN);
        fclose($idxFp);
        return false;
    }
    $frameBytes = cctv_compress_jpeg_for_archive($rawBytes);
    $len = strlen($frameBytes);

    $packFp = @fopen($packPath, 'c+b');
    if (!$packFp) {
        flock($idxFp, LOCK_UN);
        fclose($idxFp);
        return false;
    }
    if (!flock($packFp, LOCK_EX)) {
        fclose($packFp);
        flock($idxFp, LOCK_UN);
        fclose($idxFp);
        return false;
    }

    fseek($packFp, 0, SEEK_END);
    $offset = ftell($packFp);
    $written = fwrite($packFp, $frameBytes);
    fflush($packFp);
    flock($packFp, LOCK_UN);
    fclose($packFp);

    if ($written !== $len) {
        flock($idxFp, LOCK_UN);
        fclose($idxFp);
        return false;
    }

    fseek($idxFp, 0, SEEK_END);
    fwrite($idxFp, $ts . '|' . $ch . '|' . $offset . '|' . $len . "\n");
    fflush($idxFp);
    flock($idxFp, LOCK_UN);
    fclose($idxFp);

    return true;
}

function cctv_delete_empty_subdirs($locationDir)
{
    $deleted = 0;
    if (!is_dir($locationDir)) {
        return 0;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($locationDir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    $dirs = array();
    foreach ($it as $info) {
        if ($info->isDir()) {
            $dirs[] = $info->getPathname();
        }
    }
    unset($it);

    foreach ($dirs as $dirPath) {
        $entries = @scandir($dirPath);
        if ($entries !== false && count($entries) === 2) {
            if (@rmdir($dirPath)) {
                $deleted++;
            }
        }
    }
    return $deleted;
}

function cctv_cleanup($snapDir, $intervalSec, $maxDays, $maxMb, $now = null)
{
    if (function_exists('set_time_limit')) {
        @set_time_limit(120);
    }
    $now = $now === null ? time() : (int) $now;
    cctv_ensure_snap_dir($snapDir);

    $archiveRoot = rtrim($snapDir, '/\\') . '/_archive';
    $junkExts = array(
        'dav' => true,
        'dav_' => true,
        'idx' => true,
        'idx_' => true,
        'mp4' => true,
        'h264' => true,
        '264' => true,
    );

    $stats = array(
        'status' => 'ok',
        'folders_scanned' => 0,
        'channels_found' => array(),
        'jpg_deleted' => 0,
        'junk_deleted' => 0,
        'dirs_deleted' => 0,
        'archived_frames' => 0,
        'archive_expired_deleted' => 0,
        'archive_cap_deleted' => 0,
        'archive_used_mb' => 0.0,
        'archive_max_mb' => (float) $maxMb,
    );

    $entries = @scandir($snapDir);
    if ($entries !== false) {
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === '_archive') {
                continue;
            }
            $locationDir = rtrim($snapDir, '/\\') . '/' . $entry;
            if (!is_dir($locationDir) || !cctv_valid_folder($entry)) {
                continue;
            }
            $stats['folders_scanned']++;

            // Single-pass scan: pisahkan file video/index DVR nyasar SEBELUM cek channel,
            // dan kelompokkan semua JPG (termasuk channel 0/tak dikenal) tanpa membuka file dulu.
            $junkPaths = array();
            $jpgByChannel = array();
            $baseLen = strlen(rtrim($locationDir, '/\\')) + 1;
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($locationDir, FilesystemIterator::SKIP_DOTS)
            );
            foreach ($it as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                $ext = strtolower($fileInfo->getExtension());
                $path = $fileInfo->getPathname();
                $mtime = @$fileInfo->getMTime();
                if ($mtime === false) {
                    continue;
                }
                $mtime = (int) $mtime;

                if (isset($junkExts[$ext])) {
                    if (($now - $mtime) >= 15) {
                        $junkPaths[] = $path;
                    }
                    continue;
                }

                if ($ext === 'jpg' || $ext === 'jpeg') {
                    $relPath = str_replace('\\', '/', substr($path, $baseLen));
                    $ch = extractChannelFromPath($relPath);
                    $chKey = $ch === null ? 0 : $ch;
                    $jpgByChannel[$chKey][] = array(
                        'path' => $path,
                        'rel' => $relPath,
                        'mtime' => $mtime,
                    );
                }
            }
            unset($it);

            // 1) Hapus semua file video/index DVR nyasar umur >= 15 detik
            foreach ($junkPaths as $jp) {
                if (@unlink($jp)) {
                    $stats['junk_deleted']++;
                }
            }

            // 2) Per channel (termasuk ch 0): sisakan maks 2 terbaru, hapus sisanya tanpa baca header
            if (!empty($jpgByChannel)) {
                $foundChs = array_keys($jpgByChannel);
                sort($foundChs, SORT_NUMERIC);
                $stats['channels_found'][$entry] = $foundChs;
            }

            foreach ($jpgByChannel as $chKey => $files) {
                usort($files, function ($a, $b) {
                    if ($b['mtime'] !== $a['mtime']) {
                        return $b['mtime'] - $a['mtime'];
                    }
                    return strcmp($b['rel'], $a['rel']);
                });

                if ($chKey === 0) {
                    $count = count($files);
                    for ($i = 2; $i < $count; $i++) {
                        if (@unlink($files[$i]['path'])) {
                            $stats['jpg_deleted']++;
                        }
                    }
                    continue;
                }

                // Pilih maks 2 JPEG lengkap; jika tak ada yang punya EOI, fallback ke header \xFF\xD8 umur >= 2 detik
                $selectedIndexes = array();
                $checkedCount = 0;
                foreach ($files as $idx => $item) {
                    $checkedCount++;
                    if (isCompleteJpeg($item['path'])) {
                        $selectedIndexes[$idx] = true;
                        if (count($selectedIndexes) >= 2) {
                            break;
                        }
                    }
                }
                if (empty($selectedIndexes)) {
                    foreach ($files as $idx => $item) {
                        if (($now - $item['mtime']) >= 2 && cctv_has_jpeg_header($item['path'])) {
                            $selectedIndexes[$idx] = true;
                            if (count($selectedIndexes) >= 2) {
                                break;
                            }
                        }
                    }
                }

                $maxSelectedIdx = empty($selectedIndexes) ? -1 : max(array_keys($selectedIndexes));
                $archived = false;
                foreach ($files as $idx => $item) {
                    if (isset($selectedIndexes[$idx])) {
                        if (!$archived) {
                            if (cctv_append_archive_frame($archiveRoot, $entry, $chKey, $item['mtime'], $item['path'], (int) $intervalSec)) {
                                $stats['archived_frames']++;
                            }
                            $archived = true;
                        }
                        continue;
                    }
                    // Lindungi file yang baru berumur < 15 detik yang lebih baru dari kandidat terpilih (sedang upload FTP)
                    if (($now - $item['mtime']) < 15 && ($maxSelectedIdx < 0 || $idx < $maxSelectedIdx)) {
                        continue;
                    }
                    if (@unlink($item['path'])) {
                        $stats['jpg_deleted']++;
                    }
                }
            }

            // 3) Hapus folder tanggal/jam kosong (jangan hapus folder lokasi induk)
            $stats['dirs_deleted'] += cctv_delete_empty_subdirs($locationDir);
        }
    }

    // 4) Hapus arsip lebih tua dari ARCHIVE_MAX_DAYS & terapkan hard cap ARCHIVE_MAX_MB
    if (is_dir($archiveRoot)) {
        $cutoffDate = date('Y-m-d', $now - ((int) $maxDays * 86400));
        $pairs = array();

        $archFolders = @scandir($archiveRoot);
        if ($archFolders !== false) {
            foreach ($archFolders as $af) {
                if ($af === '.' || $af === '..') {
                    continue;
                }
                $afDir = $archiveRoot . '/' . $af;
                if (!is_dir($afDir)) {
                    continue;
                }
                $files = @scandir($afDir);
                if ($files === false) {
                    continue;
                }
                $datesSeen = array();
                foreach ($files as $f) {
                    if (preg_match('/^(\d{4}-\d{2}-\d{2})\.(pack|idx)$/', $f, $m)) {
                        $datesSeen[$m[1]] = true;
                    }
                }
                foreach (array_keys($datesSeen) as $dateStr) {
                    $packPath = $afDir . '/' . $dateStr . '.pack';
                    $idxPath = $afDir . '/' . $dateStr . '.idx';
                    if ($dateStr < $cutoffDate) {
                        $removedAny = false;
                        if (is_file($packPath) && @unlink($packPath)) {
                            $removedAny = true;
                        }
                        if (is_file($idxPath) && @unlink($idxPath)) {
                            $removedAny = true;
                        }
                        if ($removedAny) {
                            $stats['archive_expired_deleted']++;
                        }
                    } else {
                        $bytes = 0;
                        if (is_file($packPath)) {
                            $bytes += (int) @filesize($packPath);
                        }
                        if (is_file($idxPath)) {
                            $bytes += (int) @filesize($idxPath);
                        }
                        $pairs[] = array(
                            'date' => $dateStr,
                            'folder' => $af,
                            'dir' => $afDir,
                            'pack' => $packPath,
                            'idx' => $idxPath,
                            'bytes' => $bytes,
                        );
                    }
                }
            }
        }

        // Terapkan hard cap ARCHIVE_MAX_MB (hapus dari tanggal paling lama)
        $maxBytes = (int) round(((float) $maxMb) * 1024 * 1024);
        $totalBytes = cctv_archive_used_bytes($archiveRoot);
        if ($totalBytes > $maxBytes && !empty($pairs)) {
            usort($pairs, function ($a, $b) {
                $cmp = strcmp($a['date'], $b['date']);
                if ($cmp !== 0) {
                    return $cmp;
                }
                return $b['bytes'] - $a['bytes'];
            });
            foreach ($pairs as $pair) {
                if ($totalBytes <= $maxBytes) {
                    break;
                }
                $removedBytes = 0;
                $removedAny = false;
                if (is_file($pair['pack'])) {
                    $sz = (int) @filesize($pair['pack']);
                    if (@unlink($pair['pack'])) {
                        $removedBytes += $sz;
                        $removedAny = true;
                    }
                }
                if (is_file($pair['idx'])) {
                    $sz = (int) @filesize($pair['idx']);
                    if (@unlink($pair['idx'])) {
                        $removedBytes += $sz;
                        $removedAny = true;
                    }
                }
                if ($removedAny) {
                    $totalBytes = max(0, $totalBytes - $removedBytes);
                    $stats['archive_cap_deleted']++;
                }
            }
        }

        // Bersihkan folder lokasi kosong di dalam _archive
        cctv_delete_empty_subdirs($archiveRoot);
        $stats['archive_used_mb'] = round(cctv_archive_used_bytes($archiveRoot) / (1024 * 1024), 2);
    }

    return $stats;
}

function cctv_send_cors($allowedOrigin)
{
    header('Access-Control-Allow-Origin: ' . $allowedOrigin);
    header('Access-Control-Expose-Headers: X-Snapshot-Time, X-Snapshot-Date, X-Snapshot-Age, X-Snapshot-Status');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    header('Vary: Origin');
}

function cctv_send_json($statusCode, $data, $extraHeaders = array())
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('X-Content-Type-Options: nosniff');
    foreach ($extraHeaders as $h) {
        header($h);
    }
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
}

function cctv_handle_snapshot($snapDir, $folder, $ch)
{
    $folderDir = rtrim($snapDir, '/\\') . '/' . $folder;
    $item = findLatestSnapshot($folderDir, $ch);

    if ($item !== null) {
        $bytes = @file_get_contents($item['path']);
        if ($bytes !== false && strlen($bytes) >= 128 && substr($bytes, 0, 2) === "\xFF\xD8") {
            $mtime = $item['mtime'];
            $age = max(0, time() - $mtime);
            http_response_code(200);
            header('Content-Type: image/jpeg');
            header('Content-Length: ' . strlen($bytes));
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            header('X-Content-Type-Options: nosniff');
            header('X-Snapshot-Time: ' . date('H:i:s', $mtime));
            header('X-Snapshot-Date: ' . date('Y-m-d H:i:s', $mtime));
            header('X-Snapshot-Age: ' . $age);
            header('X-Snapshot-Status: ok');
            echo $bytes;
            return;
        }
    }

    cctv_send_json(404, array(
        'status' => 'waiting',
        'folder' => $folder,
        'channel' => $ch,
    ), array('X-Snapshot-Status: waiting'));
}

function cctv_handle_history_meta($snapDir, $folder, $ch, $dateParam)
{
    if ($dateParam !== '' && !cctv_valid_date($dateParam)) {
        cctv_send_json(400, array('status' => 'error', 'message' => 'Invalid date'));
        return;
    }

    $archiveRoot = rtrim($snapDir, '/\\') . '/_archive';
    $folderArchive = $archiveRoot . '/' . $folder;
    $dates = array();

    if (is_dir($folderArchive)) {
        $entries = @scandir($folderArchive);
        if ($entries !== false) {
            foreach ($entries as $entry) {
                if (preg_match('/^(\d{4}-\d{2}-\d{2})\.idx$/', $entry, $m)) {
                    $dateStr = $m[1];
                    $packPath = $folderArchive . '/' . $dateStr . '.pack';
                    if (!is_file($packPath)) {
                        continue;
                    }
                    $rows = cctv_read_idx($folderArchive . '/' . $entry, $ch);
                    if (!empty($rows)) {
                        $dates[] = $dateStr;
                    }
                }
            }
        }
    }
    rsort($dates);

    if ($dateParam !== '') {
        $selectedDate = $dateParam;
    } elseif (!empty($dates)) {
        $selectedDate = $dates[0];
    } else {
        $selectedDate = date('Y-m-d');
    }

    $frames = array();
    $idxPath = $folderArchive . '/' . $selectedDate . '.idx';
    $packPath = $folderArchive . '/' . $selectedDate . '.pack';
    if (is_file($idxPath) && is_file($packPath)) {
        $rows = cctv_read_idx($idxPath, $ch);
        foreach ($rows as $row) {
            $frames[] = array(
                'ts' => $row['ts'],
                'time' => date('H:i', $row['ts']),
                'sec' => date('H:i:s', $row['ts']),
            );
        }
    }

    $usedMb = round(cctv_archive_used_bytes($archiveRoot) / (1024 * 1024), 2);
    $intervalMin = round(((float) ARCHIVE_INTERVAL_SEC) / 60, 2);

    cctv_send_json(200, array(
        'status' => 'ok',
        'dates' => $dates,
        'selected_date' => $selectedDate,
        'frames' => $frames,
        'storage' => array(
            'used_mb' => $usedMb,
            'max_mb' => (float) ARCHIVE_MAX_MB,
            'max_days' => (int) ARCHIVE_MAX_DAYS,
            'interval_min' => $intervalMin,
        ),
    ));
}

function cctv_handle_history_frame($snapDir, $folder, $ch, $dateParam, $tsRaw)
{
    if (!cctv_valid_date($dateParam)) {
        cctv_send_json(400, array('status' => 'error', 'message' => 'Invalid date'));
        return;
    }
    $ts = cctv_valid_ts($tsRaw);
    if ($ts === null) {
        cctv_send_json(400, array('status' => 'error', 'message' => 'Invalid ts'));
        return;
    }

    $folderArchive = rtrim($snapDir, '/\\') . '/_archive/' . $folder;
    $idxPath = $folderArchive . '/' . $dateParam . '.idx';
    $packPath = $folderArchive . '/' . $dateParam . '.pack';

    if (!is_file($idxPath) || !is_file($packPath)) {
        cctv_send_json(404, array('status' => 'not_found'));
        return;
    }

    $rows = cctv_read_idx($idxPath, $ch);
    $match = null;
    foreach ($rows as $row) {
        if ($row['ts'] === $ts) {
            $match = $row;
            break;
        }
    }
    if ($match === null) {
        cctv_send_json(404, array('status' => 'not_found'));
        return;
    }

    $packSize = @filesize($packPath);
    if ($packSize === false || ($match['offset'] + $match['len']) > $packSize) {
        cctv_send_json(404, array('status' => 'not_found'));
        return;
    }

    $fp = @fopen($packPath, 'rb');
    if (!$fp) {
        cctv_send_json(500, array('status' => 'error', 'message' => 'Read failed'));
        return;
    }
    @flock($fp, LOCK_SH);
    fseek($fp, $match['offset']);
    $bytes = fread($fp, $match['len']);
    @flock($fp, LOCK_UN);
    fclose($fp);

    if ($bytes === false || strlen($bytes) !== $match['len']) {
        cctv_send_json(404, array('status' => 'not_found'));
        return;
    }

    http_response_code(200);
    header('Content-Type: image/jpeg');
    header('Content-Length: ' . strlen($bytes));
    header('Cache-Control: private, max-age=86400');
    header('X-Content-Type-Options: nosniff');
    header('X-Snapshot-Time: ' . date('H:i:s', $ts));
    header('X-Snapshot-Date: ' . date('Y-m-d H:i:s', $ts));
    header('X-Snapshot-Age: ' . max(0, time() - $ts));
    header('X-Snapshot-Status: archive');
    echo $bytes;
}

function cctv_dispatch()
{
    $required = array('SECRET_KEY', 'CLEANUP_TOKEN', 'ALLOWED_ORIGIN', 'SNAP_DIR', 'ARCHIVE_INTERVAL_SEC', 'ARCHIVE_MAX_DAYS', 'ARCHIVE_MAX_MB');
    foreach ($required as $constName) {
        if (!defined($constName)) {
            if (PHP_SAPI === 'cli') {
                fwrite(STDERR, json_encode(array('status' => 'error', 'message' => 'Missing config: ' . $constName)) . "\n");
                exit(1);
            }
            cctv_send_json(500, array('status' => 'error', 'message' => 'Server not configured'));
            return;
        }
    }

    cctv_ensure_snap_dir(SNAP_DIR);

    if (PHP_SAPI === 'cli') {
        $argv = isset($_SERVER['argv']) ? $_SERVER['argv'] : array();
        $cmd = isset($argv[1]) ? $argv[1] : '';
        if ($cmd !== 'cleanup') {
            fwrite(STDERR, json_encode(array('status' => 'error', 'message' => 'Usage: php index.php cleanup')) . "\n");
            exit(1);
        }
        $stats = cctv_cleanup(SNAP_DIR, ARCHIVE_INTERVAL_SEC, ARCHIVE_MAX_DAYS, ARCHIVE_MAX_MB);
        if (empty($stats['channels_found'])) {
            $stats['channels_found'] = (object) array();
        }
        echo json_encode($stats, JSON_UNESCAPED_SLASHES) . "\n";
        return;
    }

    cctv_send_cors(ALLOWED_ORIGIN);

    $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
    if ($method === 'OPTIONS') {
        http_response_code(204);
        return;
    }
    if ($method !== 'GET') {
        cctv_send_json(405, array('status' => 'error', 'message' => 'Method not allowed'));
        return;
    }

    $action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : '';

    if ($action === 'cleanup') {
        $token = isset($_GET['token']) && is_string($_GET['token']) ? $_GET['token'] : '';
        if (CLEANUP_TOKEN === '' || $token === '' || !hash_equals(CLEANUP_TOKEN, $token)) {
            cctv_send_json(403, array('status' => 'error', 'message' => 'Forbidden'));
            return;
        }
        $stats = cctv_cleanup(SNAP_DIR, ARCHIVE_INTERVAL_SEC, ARCHIVE_MAX_DAYS, ARCHIVE_MAX_MB);
        if (empty($stats['channels_found'])) {
            $stats['channels_found'] = (object) array();
        }
        cctv_send_json(200, $stats);
        return;
    }

    if ($action !== 'snapshot' && $action !== 'history_meta' && $action !== 'history_frame') {
        cctv_send_json(400, array('status' => 'error', 'message' => 'Invalid action'));
        return;
    }

    $folder = isset($_GET['folder']) && is_string($_GET['folder']) ? $_GET['folder'] : '';
    $chRaw = isset($_GET['ch']) && is_string($_GET['ch']) ? $_GET['ch'] : '';
    $expRaw = isset($_GET['exp']) && is_string($_GET['exp']) ? $_GET['exp'] : '';
    $sig = isset($_GET['sig']) && is_string($_GET['sig']) ? $_GET['sig'] : '';

    if (!cctv_verify_hmac($folder, $chRaw, $expRaw, $sig, SECRET_KEY)) {
        cctv_send_json(403, array('status' => 'error', 'message' => 'Forbidden'));
        return;
    }

    $ch = (int) $chRaw;

    if ($action === 'snapshot') {
        cctv_handle_snapshot(SNAP_DIR, $folder, $ch);
        return;
    }

    if ($action === 'history_meta') {
        $dateParam = isset($_GET['date']) && is_string($_GET['date']) ? $_GET['date'] : '';
        cctv_handle_history_meta(SNAP_DIR, $folder, $ch, $dateParam);
        return;
    }

    $dateParam = isset($_GET['date']) && is_string($_GET['date']) ? $_GET['date'] : '';
    $tsRaw = isset($_GET['ts']) && is_string($_GET['ts']) ? $_GET['ts'] : '';
    cctv_handle_history_frame(SNAP_DIR, $folder, $ch, $dateParam, $tsRaw);
}

if (!defined('CCTV_NODE_LIB_ONLY')) {
    cctv_dispatch();
}
