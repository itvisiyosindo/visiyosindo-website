<?php
/**
 * Self-check test suite for standalone cctv-node module.
 * Run: php tests/cctv_node_test.php
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

define('CCTV_NODE_LIB_ONLY', true);
define('CCTV_NODE_CONFIG', __DIR__ . '/../cctv-node/config.example.php');
require_once __DIR__ . '/../cctv-node/index.php';

$passed = 0;
$failed = 0;

function t_assert($cond, $msg)
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
    } else {
        $failed++;
        fwrite(STDERR, "[FAIL] $msg\n");
    }
}

function t_make_jpeg($tag = 'frame', $size = 512)
{
    $header = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00";
    $footer = "\xFF\xD9";
    $bodyLen = max(128, $size) - strlen($header) - strlen($footer);
    $body = str_pad($tag . ':', $bodyLen, 'A');
    return $header . substr($body, 0, $bodyLen) . $footer;
}

function t_rmdir_rf($dir)
{
    if (!is_dir($dir)) {
        return;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $item) {
        if ($item->isDir()) {
            @rmdir($item->getPathname());
        } else {
            @unlink($item->getPathname());
        }
    }
    unset($it);
    @rmdir($dir);
}

function t_write_file($path, $content, $mtime = null)
{
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($path, $content);
    if ($mtime !== null) {
        touch($path, $mtime);
    }
}

function t_http_request($url, $method = 'GET')
{
    $ctx = stream_context_create(array(
        'http' => array(
            'method' => $method,
            'ignore_errors' => true,
            'timeout' => 5,
        ),
    ));
    $body = @file_get_contents($url, false, $ctx);
    $rawHeaders = isset($http_response_header) ? $http_response_header : array();
    $status = 0;
    $headers = array();
    foreach ($rawHeaders as $i => $line) {
        if ($i === 0 && preg_match('#HTTP/\S+\s+(\d+)#', $line, $m)) {
            $status = (int) $m[1];
        } elseif (strpos($line, ':') !== false) {
            list($k, $v) = explode(':', $line, 2);
            $headers[strtolower(trim($k))] = trim($v);
        }
    }
    return array('status' => $status, 'headers' => $headers, 'body' => $body === false ? '' : $body);
}

// =========================================================================
// 1. Test validasi HMAC-SHA256 & input traversal
// =========================================================================
$secret = 'test_secret_key_for_hmac_verification_123456';
$now = 1798684200; // 2026-12-31 09:30:00 WIB
$exp = $now + 120;
$sig = cctv_sign_token('kantor_pusat', 4, $exp, $secret);

t_assert(cctv_verify_hmac('kantor_pusat', '4', (string) $exp, $sig, $secret, $now), 'HMAC valid diterima');
t_assert(!cctv_verify_hmac('kantor_pusat', '4', (string) ($now - 1), cctv_sign_token('kantor_pusat', 4, $now - 1, $secret), $secret, $now), 'HMAC expired ditolak');
t_assert(!cctv_verify_hmac('kantor_pusat', '4', (string) $exp, substr($sig, 0, -1) . '0', $secret, $now), 'HMAC signature salah ditolak');
t_assert(!cctv_verify_hmac('kantor_lain', '4', (string) $exp, $sig, $secret, $now), 'HMAC folder diubah ditolak');
t_assert(!cctv_verify_hmac('kantor_pusat', '5', (string) $exp, $sig, $secret, $now), 'HMAC channel diubah ditolak');
t_assert(!cctv_verify_hmac('../etc', '1', (string) $exp, cctv_sign_token('../etc', 1, $exp, $secret), $secret, $now), 'Path traversal folder ditolak');
t_assert(!cctv_verify_hmac('_archive', '1', (string) $exp, cctv_sign_token('_archive', 1, $exp, $secret), $secret, $now), 'Folder _archive ditolak');
t_assert(!cctv_verify_hmac('kantor_pusat', '0', (string) $exp, cctv_sign_token('kantor_pusat', 0, $exp, $secret), $secret, $now), 'Channel 0 ditolak');
t_assert(!cctv_verify_hmac('kantor_pusat', '65', (string) $exp, cctv_sign_token('kantor_pusat', 65, $exp, $secret), $secret, $now), 'Channel 65 ditolak');
t_assert(cctv_valid_date('2026-12-31') && !cctv_valid_date('2026-02-30') && !cctv_valid_date('../2026-12-31'), 'Validasi tanggal ketat');

// =========================================================================
// 2. Test parser channel Dahua XVR & Hikvision DVR
// =========================================================================
$channelCases = array(
    // 1) Dahua
    array('2026-12-31/001/jpg/09/15.30.00[M][0@0][0].jpg', 1),
    array('9C04A8BPAG01234/2026-12-31/016/jpg/23/59.01.jpg', 16),
    array('20261231/3/jpg/08/snap.jpg', 3),
    array('20261231/008/jpg/12/30/05.jpg', 8),
    // 2) Folder eksplisit
    array('ch1/2026-12-31/snap.jpg', 1),
    array('ch02/snap.jpg', 2),
    array('cam3/09/img.jpg', 3),
    array('Camera 01/2026/snap.jpg', 1),
    array('Channel2/snap.jpg', 2),
    array('D01/2026-12-31/001.jpg', 1),
    array('sub/D12/pic.jpeg', 12),
    // 3) Dahua XVR/NVR & Hikvision filename
    array('192.168.0.88/2026-12-31/XVR_ch1_20261231110148_T.jpg', 1),
    array('192.168.0.88/2026-12-31/XVR_ch2_20261231110148_T.jpg', 2),
    array('192.168.0.88/2026-12-31/XVR_ch3_20261231110148_T.jpg', 3),
    array('192.168.0.88/2026-12-31/XVR_ch4_20261231110148_T.jpg', 4),
    array('192.168.0.88/2026-12-31/XVR_ch02_20261231110148_T.jpg', 2),
    array('192.168.0.88/2026-12-31/NVR_ch3_20261231110148_T.jpg', 3),
    array('192.168.0.88/2026-12-31/XVR_ch4_20261231110148_T.JPG', 4),
    array('192.168.0.88/2026-12-31/DVR-camera08-20261231.jpg', 8),
    array('192.168.0.88/2026-12-31/XVR_d05_20261231.jpg', 5),
    array('192.168.1.64_01_20261228091500123_TIMING.jpg', 1),
    array('NVR_14_20261228102030_MOTION.jpg', 14),
    array('ch01_20261228_0900.jpg', 1),
    array('cam1.jpg', 1),
    array('cam09_frame.jpeg', 9),
    // 4) Fallback angka sebelum jpg/pic (bukan folder jam sesudah jpg/)
    array('site/005/jpg/09/img.jpg', 5),
    array('11/pic/14/img.jpg', 11),
    array('2026-12-31/jpg/09/img.jpg', null),
    array('jpg/09/img.jpg', null),
    array('2026-12-31/65/jpg/09/img.jpg', null),
    array('random/folder/photo.jpg', null),
);

foreach ($channelCases as $case) {
    $got = extractChannelFromPath($case[0]);
    t_assert($got === $case[1], "Channel parse '{$case[0]}' expected " . var_export($case[1], true) . ', got ' . var_export($got, true));
}

// =========================================================================
// 3. Test proteksi partial JPEG & auto .htaccess
// =========================================================================
$tmpRoot = sys_get_temp_dir() . '/cctv_node_test_' . bin2hex(random_bytes(4));
$snapDir = $tmpRoot . '/snap';
mkdir($snapDir, 0755, true);

try {
    cctv_ensure_snap_dir($snapDir);
    $htaccessPath = $snapDir . '/.htaccess';
    t_assert(is_file($htaccessPath), '.htaccess dibuat otomatis di snap/');
    $htContent = file_get_contents($htaccessPath);
    t_assert(
        strpos($htContent, 'Options -Indexes') !== false
        && strpos($htContent, 'Require all denied') !== false
        && strpos($htContent, 'Deny from all') !== false,
        '.htaccess berisi Options -Indexes dan Require all denied / Deny from all'
    );
    foreach (array('lt1', 'lt2', 'lt3', 'gudang', 'yogya') as $defLoc) {
        t_assert(is_dir($snapDir . '/' . $defLoc), "Folder default snap/{$defLoc} dibuat otomatis");
    }

    $loc = $snapDir . '/gudang';
    // Valid older JPEG
    $validOld = $loc . '/2026-12-31/001/jpg/09/01.jpg';
    t_write_file($validOld, t_make_jpeg('valid_old'), $now - 60);
    // Partial newer JPEG (missing \xFF\xD9)
    $partialNoEoi = $loc . '/2026-12-31/001/jpg/09/02.jpg';
    t_write_file($partialNoEoi, "\xFF\xD8" . str_repeat('X', 300), $now - 10);
    // Too small JPEG (< 128 bytes)
    $tooSmall = $loc . '/2026-12-31/001/jpg/09/03.jpg';
    t_write_file($tooSmall, "\xFF\xD8" . str_repeat('X', 50) . "\xFF\xD9", $now - 5);
    // Wrong header JPEG
    $badHead = $loc . '/2026-12-31/001/jpg/09/04.jpg';
    t_write_file($badHead, "PNG\x00" . str_repeat('X', 300) . "\xFF\xD9", $now - 2);

    t_assert(cctv_is_valid_jpeg($validOld), 'JPEG valid lolos cek');
    t_assert(!cctv_is_valid_jpeg($partialNoEoi), 'Partial JPEG tanpa FFD9 ditolak');
    t_assert(!cctv_is_valid_jpeg($tooSmall), 'JPEG < 128 byte ditolak');
    t_assert(!cctv_is_valid_jpeg($badHead), 'JPEG tanpa header FFD8 ditolak');

    $scanned = cctv_scan_channel_jpegs($loc, 1);
    t_assert(count($scanned) === 1 && realpath($scanned[0]['path']) === realpath($validOld), 'Scan hanya memilih JPEG utuh dan melewati partial JPEG');

    // =====================================================================
    // 4. Test cleanup (.dav/.jpg, folder kosong, arsip terpaket)
    // =====================================================================
    // Tambah 3 JPEG valid untuk ch 1 (total 4 valid: harus tersisa 2 terbaru)
    $jpg2 = $loc . '/2026-12-31/001/jpg/09/10.jpg';
    $jpg3 = $loc . '/2026-12-31/001/jpg/09/20.jpg';
    $jpg4 = $loc . '/2026-12-31/001/jpg/09/30.jpg';
    t_write_file($jpg2, t_make_jpeg('frame2', 1024), $now - 40);
    t_write_file($jpg3, t_make_jpeg('frame3', 1024), $now - 20);
    t_write_file($jpg4, t_make_jpeg('frame4', 1024), $now - 5);

    // File nyasar DVR umur >= 15 detik (harus dihapus) dan umur 5 detik (harus dibiarkan)
    $oldJunkExts = array('dav', 'dav_', 'idx', 'idx_', 'mp4', 'h264', '264');
    foreach ($oldJunkExts as $ext) {
        t_write_file($loc . '/2026-12-31/001/dav/old.' . $ext, 'junkdata', $now - 30);
    }
    $freshDav = $loc . '/2026-12-31/001/dav/fresh.dav';
    t_write_file($freshDav, 'uploading', $now - 5);

    // Folder tanggal/jam kosong (harus dihapus), sementara folder lokasi induk tetap ada
    $emptyHourDir = $loc . '/2026-12-30/001/jpg/08';
    mkdir($emptyHourDir, 0755, true);

    $stats1 = cctv_cleanup($snapDir, 300, 7, 500, $now);
    t_assert($stats1['junk_deleted'] === count($oldJunkExts), 'Semua file DVR nyasar >= 15 detik terhapus');
    t_assert(is_file($freshDav), 'File .dav < 15 detik tidak dihapus');
    t_assert($stats1['jpg_deleted'] === 2, 'Hanya menyisakan 2 JPG terbaru per channel (2 terhapus)');
    t_assert(is_file($jpg4) && is_file($jpg3) && !is_file($jpg2) && !is_file($validOld), '2 JPG terbaru dipertahankan, 2 lama terhapus');
    t_assert(!is_dir($emptyHourDir) && !is_dir($loc . '/2026-12-30'), 'Folder tanggal/jam kosong terhapus');
    t_assert(is_dir($loc), 'Folder lokasi induk tidak dihapus');
    t_assert($stats1['archived_frames'] === 1, '1 frame terbaru diarsipkan ke pack/idx');

    // Verifikasi isi .idx dan potongan byte .pack
    $todayStr = date('Y-m-d', $now - 5);
    $idxPath = $snapDir . '/_archive/gudang/' . $todayStr . '.idx';
    $packPath = $snapDir . '/_archive/gudang/' . $todayStr . '.pack';
    t_assert(is_file($idxPath) && is_file($packPath), 'File arsip .idx dan .pack terbentuk');
    $rows = cctv_read_idx($idxPath, 1);
    t_assert(count($rows) === 1 && $rows[0]['ts'] === ($now - 5), 'Baris .idx mencatat ts|ch|offset|len dengan benar');
    $packedBytes = file_get_contents($packPath, false, null, $rows[0]['offset'], $rows[0]['len']);
    t_assert(substr($packedBytes, 0, 2) === "\xFF\xD8" && substr($packedBytes, -2) === "\xFF\xD9", 'Byte di .pack adalah JPEG valid');

    // Cleanup kedua dalam < 300 detik tidak menambah duplikat frame
    $jpgTooSoon = $loc . '/2026-12-31/001/jpg/09/31.jpg';
    t_write_file($jpgTooSoon, t_make_jpeg('frame_soon', 1024), $now + 100);
    $stats2 = cctv_cleanup($snapDir, 300, 7, 500, $now + 110);
    t_assert($stats2['archived_frames'] === 0, 'Frame baru < ARCHIVE_INTERVAL_SEC tidak diduplikasi ke arsip');

    // Cleanup ketiga >= 300 detik menambah frame kedua
    $jpgNext = $loc . '/2026-12-31/001/jpg/09/35.jpg';
    t_write_file($jpgNext, t_make_jpeg('frame_next', 1024), $now + 305);
    $stats3 = cctv_cleanup($snapDir, 300, 7, 500, $now + 310);
    t_assert($stats3['archived_frames'] === 1, 'Frame baru >= ARCHIVE_INTERVAL_SEC ditambahkan ke arsip');
    $rowsAfter = cctv_read_idx($idxPath, 1);
    t_assert(count($rowsAfter) === 2, 'Total 2 frame tersimpan pada hari yang sama');

    // =====================================================================
    // 5. Test retensi ARCHIVE_MAX_DAYS & hard cap ARCHIVE_MAX_MB
    // =====================================================================
    $archDir = $snapDir . '/_archive/gudang';
    $expiredDate = date('Y-m-d', $now - 9 * 86400); // 9 hari lalu (> 7 hari)
    $oldCapDate = date('Y-m-d', $now - 3 * 86400);  // 3 hari lalu
    $midCapDate = date('Y-m-d', $now - 2 * 86400);  // 2 hari lalu

    t_write_file($archDir . '/' . $expiredDate . '.pack', str_repeat('E', 4096));
    t_write_file($archDir . '/' . $expiredDate . '.idx', ($now - 9 * 86400) . "|1|0|4096\n");
    t_write_file($archDir . '/' . $oldCapDate . '.pack', str_repeat('O', 8192));
    t_write_file($archDir . '/' . $oldCapDate . '.idx', ($now - 3 * 86400) . "|1|0|8192\n");
    t_write_file($archDir . '/' . $midCapDate . '.pack', str_repeat('M', 8192));
    t_write_file($archDir . '/' . $midCapDate . '.idx', ($now - 2 * 86400) . "|1|0|8192\n");

    // Set hard cap 0.01 MB (~10,486 bytes): expired dihapus, lalu oldCapDate dihapus agar total <= 10.4 KB
    $statsCap = cctv_cleanup($snapDir, 300, 7, 0.01, $now + 310);
    t_assert($statsCap['archive_expired_deleted'] === 1, 'Arsip > ARCHIVE_MAX_DAYS dihapus');
    t_assert(!is_file($archDir . '/' . $expiredDate . '.pack'), 'File arsip kadaluarsa hilang');
    t_assert($statsCap['archive_cap_deleted'] >= 1, 'Hard cap ARCHIVE_MAX_MB menghapus arsip tertua');
    t_assert(!is_file($archDir . '/' . $oldCapDate . '.pack'), 'Arsip tanggal paling lama dihapus lebih dulu oleh hard cap');
    t_assert(is_file($packPath), 'Arsip tanggal terbaru tetap dipertahankan');
    t_assert(cctv_archive_used_bytes($snapDir . '/_archive') <= (int) round(0.01 * 1024 * 1024), 'Ukuran akhir _archive di bawah batas hard cap');

    // =====================================================================
    // 6. Test HTTP API end-to-end & CLI cleanup
    // =====================================================================
    $httpConfig = $tmpRoot . '/test_config.php';
    $httpSecret = 'http_test_secret_9876543210';
    $httpCleanupToken = 'http_cleanup_token_123456';
    $routerFile = $tmpRoot . '/router.php';

    t_write_file($httpConfig, "<?php\n"
        . "define('SECRET_KEY', " . var_export($httpSecret, true) . ");\n"
        . "define('CLEANUP_TOKEN', " . var_export($httpCleanupToken, true) . ");\n"
        . "define('ALLOWED_ORIGIN', 'https://office.visiyosindo.id');\n"
        . "define('SNAP_DIR', " . var_export($snapDir, true) . ");\n"
        . "define('ARCHIVE_INTERVAL_SEC', 300);\n"
        . "define('ARCHIVE_MAX_DAYS', 7);\n"
        . "define('ARCHIVE_MAX_MB', 500);\n");

    $indexRealPath = realpath(__DIR__ . '/../cctv-node/index.php');
    t_write_file($routerFile, "<?php\n"
        . "define('CCTV_NODE_CONFIG', " . var_export($httpConfig, true) . ");\n"
        . "require " . var_export($indexRealPath, true) . ";\n");

    // Uji CLI cleanup lewat wrapper yang memakai config test
    $cliCmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($routerFile) . ' cleanup';
    $cliOut = array();
    $cliCode = 0;
    exec($cliCmd, $cliOut, $cliCode);
    $cliJson = json_decode(implode("\n", $cliOut), true);
    t_assert($cliCode === 0 && is_array($cliJson) && $cliJson['status'] === 'ok', 'CLI cleanup berjalan sukses dan mengembalikan JSON stats');

    // Jalankan PHP built-in server di port lokal acak
    $sock = @stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
    $port = 0;
    if ($sock) {
        $name = stream_socket_get_name($sock, false);
        fclose($sock);
        $parts = explode(':', $name);
        $port = (int) end($parts);
    }
    t_assert($port > 0, 'Berhasil mengalokasikan port lokal untuk uji HTTP');

    $desc = array(
        0 => array('pipe', 'r'),
        1 => array('pipe', 'w'),
        2 => array('pipe', 'w'),
    );
    $serverCmd = escapeshellarg(PHP_BINARY) . ' -S 127.0.0.1:' . $port . ' ' . escapeshellarg($routerFile);
    $proc = proc_open($serverCmd, $desc, $pipes);
    t_assert(is_resource($proc), 'Server uji PHP berhasil dijalankan');

    // Tunggu server siap (maks 3 detik)
    $ready = false;
    for ($i = 0; $i < 30; $i++) {
        $c = @fsockopen('127.0.0.1', $port, $e1, $e2, 0.1);
        if ($c) {
            fclose($c);
            $ready = true;
            break;
        }
        usleep(100000);
    }
    t_assert($ready, 'Server uji PHP siap menerima koneksi');

    if ($ready) {
        $base = 'http://127.0.0.1:' . $port . '/';
        $liveExp = time() + 120;
        $sigCh1 = cctv_sign_token('gudang', 1, $liveExp, $httpSecret);
        $sigCh9 = cctv_sign_token('gudang', 9, $liveExp, $httpSecret);

        // OPTIONS preflight
        $rOpt = t_http_request($base . '?action=snapshot', 'OPTIONS');
        t_assert($rOpt['status'] === 204, 'OPTIONS preflight mengembalikan HTTP 204');
        t_assert(($rOpt['headers']['access-control-allow-origin'] ?? '') === 'https://office.visiyosindo.id', 'Header CORS Allow-Origin sesuai');
        t_assert(strpos($rOpt['headers']['access-control-expose-headers'] ?? '', 'X-Snapshot-Age') !== false, 'Header CORS Expose-Headers sesuai');

        // Unauthorized snapshot -> 403
        $r403 = t_http_request($base . '?action=snapshot&folder=gudang&ch=1&exp=' . $liveExp . '&sig=bad');
        t_assert($r403['status'] === 403, 'Signature salah mengembalikan HTTP 403');

        // Waiting snapshot (ch 9 belum ada foto) -> 404 JSON + X-Snapshot-Status: waiting
        $rWait = t_http_request($base . '?action=snapshot&folder=gudang&ch=9&exp=' . $liveExp . '&sig=' . $sigCh9);
        $waitJson = json_decode($rWait['body'], true);
        t_assert($rWait['status'] === 404, 'Channel tanpa foto mengembalikan HTTP 404');
        t_assert(($rWait['headers']['x-snapshot-status'] ?? '') === 'waiting', 'Header X-Snapshot-Status: waiting terkirim');
        t_assert(($waitJson['status'] ?? '') === 'waiting' && ($waitJson['channel'] ?? 0) === 9, 'Body JSON waiting sesuai');

        // Snapshot valid -> 200 JPEG + headers
        $rSnap = t_http_request($base . '?action=snapshot&folder=gudang&ch=1&exp=' . $liveExp . '&sig=' . $sigCh1);
        t_assert($rSnap['status'] === 200, 'Snapshot valid mengembalikan HTTP 200');
        t_assert(($rSnap['headers']['content-type'] ?? '') === 'image/jpeg', 'Content-Type image/jpeg');
        t_assert(($rSnap['headers']['x-content-type-options'] ?? '') === 'nosniff', 'X-Content-Type-Options: nosniff');
        t_assert(isset($rSnap['headers']['x-snapshot-time'], $rSnap['headers']['x-snapshot-date'], $rSnap['headers']['x-snapshot-age']), 'Header X-Snapshot-* lengkap');
        t_assert(substr($rSnap['body'], 0, 2) === "\xFF\xD8" && substr($rSnap['body'], -2) === "\xFF\xD9", 'Body snapshot adalah JPEG valid');

        // history_meta -> 200 JSON
        $rMeta = t_http_request($base . '?action=history_meta&folder=gudang&ch=1&exp=' . $liveExp . '&sig=' . $sigCh1);
        $metaJson = json_decode($rMeta['body'], true);
        t_assert($rMeta['status'] === 200 && ($metaJson['status'] ?? '') === 'ok', 'history_meta mengembalikan HTTP 200 OK');
        t_assert(!empty($metaJson['dates']) && !empty($metaJson['frames']), 'history_meta berisi daftar tanggal dan frame');
        t_assert(isset($metaJson['storage']['used_mb'], $metaJson['storage']['max_mb'], $metaJson['storage']['max_days'], $metaJson['storage']['interval_min']), 'history_meta berisi info storage lengkap');

        // history_frame -> 200 JPEG dengan cache 86400
        $firstFrameTs = $metaJson['frames'][0]['ts'];
        $selDate = $metaJson['selected_date'];
        $rFrame = t_http_request($base . '?action=history_frame&folder=gudang&ch=1&date=' . $selDate . '&ts=' . $firstFrameTs . '&exp=' . $liveExp . '&sig=' . $sigCh1);
        t_assert($rFrame['status'] === 200, 'history_frame valid mengembalikan HTTP 200');
        t_assert(($rFrame['headers']['content-type'] ?? '') === 'image/jpeg', 'history_frame Content-Type image/jpeg');
        t_assert(strpos($rFrame['headers']['cache-control'] ?? '', 'max-age=86400') !== false, 'history_frame Cache-Control private max-age=86400');
        t_assert(substr($rFrame['body'], 0, 2) === "\xFF\xD8" && substr($rFrame['body'], -2) === "\xFF\xD9", 'history_frame body JPEG valid');

        // history_frame cross-channel ditolak (404)
        $rFrameWrongCh = t_http_request($base . '?action=history_frame&folder=gudang&ch=9&date=' . $selDate . '&ts=' . $firstFrameTs . '&exp=' . $liveExp . '&sig=' . $sigCh9);
        t_assert($rFrameWrongCh['status'] === 404, 'history_frame menolak ts milik channel lain');

        // HTTP cleanup token check
        $rCleanBad = t_http_request($base . '?action=cleanup&token=wrong');
        t_assert($rCleanBad['status'] === 403, 'HTTP cleanup dengan token salah ditolak (403)');
        $rCleanOk = t_http_request($base . '?action=cleanup&token=' . $httpCleanupToken);
        $cleanJson = json_decode($rCleanOk['body'], true);
        t_assert($rCleanOk['status'] === 200 && ($cleanJson['status'] ?? '') === 'ok', 'HTTP cleanup dengan token valid sukses (200)');
    }

    if (is_resource($proc)) {
        foreach ($pipes as $p) {
            if (is_resource($p)) {
                fclose($p);
            }
        }
        proc_terminate($proc);
        proc_close($proc);
    }

    // =====================================================================
    // 7. Test bridge public_html/cctv-node/index.php -> core/cctv-node/index.php
    // =====================================================================
    $simPublicHtml = $tmpRoot . '/sim_public_html';
    $simCoreNode = $simPublicHtml . '/core/cctv-node';
    $simBridgeDir = $simPublicHtml . '/cctv-node';
    mkdir($simCoreNode, 0755, true);
    mkdir($simBridgeDir, 0755, true);
    copy(__DIR__ . '/../cctv-node/index.php', $simCoreNode . '/index.php');
    copy(__DIR__ . '/../public/cctv-node/index.php', $simBridgeDir . '/index.php');
    t_write_file($simCoreNode . '/config.php', "<?php\n"
        . "define('SECRET_KEY', 'bridge_test_secret');\n"
        . "define('CLEANUP_TOKEN', 'bridge_cleanup_token');\n"
        . "define('ALLOWED_ORIGIN', 'https://office.visiyosindo.id');\n"
        . "define('SNAP_DIR', __DIR__ . '/snap');\n"
        . "define('ARCHIVE_INTERVAL_SEC', 300);\n"
        . "define('ARCHIVE_MAX_DAYS', 7);\n"
        . "define('ARCHIVE_MAX_MB', 1500);\n");

    $bridgeOut = array();
    $bridgeCode = 0;
    exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($simBridgeDir . '/index.php') . ' cleanup', $bridgeOut, $bridgeCode);
    $bridgeJson = json_decode(implode("\n", $bridgeOut), true);
    t_assert($bridgeCode === 0 && ($bridgeJson['status'] ?? '') === 'ok', 'Bridge public_html/cctv-node/index.php mengeksekusi core/cctv-node/index.php');
    t_assert(is_file($simCoreNode . '/snap/.htaccess'), 'Bridge membuat snap/.htaccess di dalam core/cctv-node/snap (bukan di folder bridge)');
    t_assert(!is_dir($simBridgeDir . '/snap'), 'Folder bridge tidak membuat folder snap/');
    t_assert(is_dir($simCoreNode . '/snap/lt1') && is_dir($simCoreNode . '/snap/yogya'), 'Bridge membuat subfolder default di core/cctv-node/snap/');

    // =====================================================================
    // 8. Test produksi: custom SNAP_DIR (/home/.../snap), XVR_ch1..4, .dav tanpa channel, & ch0 cleanup
    // =====================================================================
    $customSnap = $tmpRoot . '/custom_home_snap';
    $lt3Dir = $customSnap . '/lt3/192.168.0.88/2026-12-31';
    for ($i = 1; $i <= 5; $i++) {
        t_write_file($lt3Dir . '/XVR_ch1_2026123111010' . $i . '_T.jpg', t_make_jpeg('xvr_ch1_' . $i), $now - (60 - $i * 10));
    }
    // File .dav / .DAV / .idx_ tanpa nomor channel sama sekali
    t_write_file($lt3Dir . '/video_stream_001.dav', 'davdata', $now - 40);
    t_write_file($lt3Dir . '/VIDEO_STREAM_002.DAV', 'davdata', $now - 40);
    t_write_file($lt3Dir . '/index_stream.idx_', 'idxdata', $now - 40);
    // 5 file JPG tanpa pola channel (channel 0) -> sisakan 2 terbaru, hapus 3 lama
    for ($i = 1; $i <= 5; $i++) {
        t_write_file($lt3Dir . '/unknown_snap_' . $i . '.jpg', t_make_jpeg('unk_' . $i), $now - (60 - $i * 10));
    }

    // Pastikan config.php yang men-define SNAP_DIR kustom dipakai sebelum default
    $customCoreNode = $tmpRoot . '/custom_core_node';
    mkdir($customCoreNode, 0755, true);
    copy(__DIR__ . '/../cctv-node/index.php', $customCoreNode . '/index.php');
    t_write_file($customCoreNode . '/config.php', "<?php\n"
        . "define('SECRET_KEY', 'custom_snap_secret');\n"
        . "define('CLEANUP_TOKEN', 'custom_snap_token');\n"
        . "define('SNAP_DIR', " . var_export($customSnap, true) . ");\n");

    // Verifikasi scan menemukan XVR_ch1 sebelum cleanup
    $lt3Scan = cctv_scan_channel_jpegs($customSnap . '/lt3', 1, 2);
    t_assert(count($lt3Scan) === 2 && strpos($lt3Scan[0]['rel'], 'XVR_ch1_20261231110105_T.jpg') !== false, 'Scan mengenali 192.168.0.88/2026-12-31/XVR_ch1_...jpg terbaru');

    // Jalankan CLI cleanup lewat customCoreNode/index.php (memakai SNAP_DIR dari config.php)
    $customOut = array();
    $customCode = 0;
    exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($customCoreNode . '/index.php') . ' cleanup', $customOut, $customCode);
    $customStats = json_decode(implode("\n", $customOut), true);
    t_assert($customCode === 0 && ($customStats['status'] ?? '') === 'ok', 'CLI cleanup memakai custom SNAP_DIR dari config.php');
    t_assert(($customStats['junk_deleted'] ?? 0) === 3, 'Semua file .dav/.DAV/.idx_ tanpa channel terhapus sebelum cek channel');
    t_assert(($customStats['jpg_deleted'] ?? 0) === 6, 'Cleanup menghapus 3 XVR_ch1 lama + 3 JPG channel 0 lama (total 6)');
    t_assert(is_file($lt3Dir . '/XVR_ch1_20261231110105_T.jpg') && is_file($lt3Dir . '/XVR_ch1_20261231110104_T.jpg') && !is_file($lt3Dir . '/XVR_ch1_20261231110101_T.jpg'), 'XVR_ch1 menyisakan 2 terbaru');
    t_assert(is_file($lt3Dir . '/unknown_snap_5.jpg') && is_file($lt3Dir . '/unknown_snap_4.jpg') && !is_file($lt3Dir . '/unknown_snap_1.jpg'), 'JPG channel 0 menyisakan 2 terbaru dan menghapus sisanya');
    t_assert(!is_dir($customCoreNode . '/snap'), 'Default __DIR__/snap tidak dibuat saat config.php menetapkan custom SNAP_DIR');
    t_assert(isset($customStats['channels_found']['lt3']) && $customStats['channels_found']['lt3'] === array(0, 1), 'channels_found melaporkan channel yang ditemukan di lt3');

    // =====================================================================
    // 9. Test Dahua XVR JPEG dengan trailing bytes setelah EOI (\xFF\xD9), fallback tanpa EOI (>=2s), & channels_found ch 1..4
    // =====================================================================
    $dahuaSnap = $tmpRoot . '/dahua_trailing_snap';
    $dahuaLt3 = $dahuaSnap . '/lt3/192.168.0.88/2026-12-31';

    // ch1..ch3: JPEG dengan trailing padding 20 byte setelah \xFF\xD9 (khas Dahua XVR)
    foreach (array(1, 2, 3) as $dch) {
        $paddedJpeg = t_make_jpeg('dahua_ch' . $dch, 512) . str_repeat("\x00", 20);
        t_write_file($dahuaLt3 . '/XVR_ch' . $dch . '_20261231110140_T.jpg', $paddedJpeg, $now - 30);
        t_write_file($dahuaLt3 . '/XVR_ch' . $dch . '_20261231110148_T.jpg', $paddedJpeg, $now - 10);
        t_write_file($dahuaLt3 . '/XVR_ch' . $dch . '_20261231110100_T.jpg', $paddedJpeg, $now - 60);
    }
    // ch4: JPEG tanpa EOI di 64 byte terakhir tapi ber-header \xFF\xD8, >= 128 byte, umur >= 2 detik (fallback)
    $noEoiFallback = "\xFF\xD8\xFF\xE0" . str_repeat('B', 400);
    $ch4File = $dahuaLt3 . '/XVR_ch4_20261231110148_T.jpg';
    t_write_file($ch4File, $noEoiFallback, $now - 5);
    // ch5: JPEG tanpa EOI baru berumur 0 detik -> tidak boleh lolos fallback (< 2 detik)
    $ch5Fresh = $dahuaLt3 . '/XVR_ch5_20261231110150_T.jpg';
    t_write_file($ch5Fresh, $noEoiFallback, $now);

    t_assert(isCompleteJpeg($dahuaLt3 . '/XVR_ch1_20261231110148_T.jpg'), 'isCompleteJpeg menerima JPEG Dahua dengan trailing bytes setelah FFD9 (dalam 64 byte terakhir)');
    t_assert(!isCompleteJpeg($ch4File), 'isCompleteJpeg menolak JPEG tanpa FFD9 di 64 byte terakhir');

    $snapCh1 = findLatestSnapshot($dahuaSnap . '/lt3', 1, $now);
    t_assert($snapCh1 !== null && strpos($snapCh1['rel'], 'XVR_ch1_20261231110148_T.jpg') !== false, 'findLatestSnapshot menemukan JPEG Dahua ch1 dengan trailing bytes');
    $snapCh4 = findLatestSnapshot($dahuaSnap . '/lt3', 4, $now);
    t_assert($snapCh4 !== null && strpos($snapCh4['rel'], 'XVR_ch4_20261231110148_T.jpg') !== false, 'findLatestSnapshot memakai fallback header FFD8 umur >= 2 detik untuk ch4');
    $snapCh5 = findLatestSnapshot($dahuaSnap . '/lt3', 5, $now);
    t_assert($snapCh5 === null, 'findLatestSnapshot menolak fallback jika umur < 2 detik (masih upload FTP)');

    // Hapus ch5 fresh sebelum test cleanup agar channels_found tepat [1,2,3,4]
    @unlink($ch5Fresh);
    $dahuaStats = cctv_cleanup($dahuaSnap, 300, 7, 1500, $now);
    t_assert($dahuaStats['archived_frames'] === 4, 'Cleanup mengarsipkan semua 4 channel Dahua (3 trailing EOI + 1 fallback >= 2s)');
    t_assert($dahuaStats['jpg_deleted'] === 3, 'Cleanup menghapus 3 JPG lama (1 per ch1..ch3)');
    t_assert(isset($dahuaStats['channels_found']['lt3']) && $dahuaStats['channels_found']['lt3'] === array(1, 2, 3, 4), 'channels_found mengembalikan {"lt3":[1,2,3,4]}');
} finally {
    t_rmdir_rf($tmpRoot);
}

echo "CCTV Node Tests: {$passed} passed, {$failed} failed\n";
exit($failed === 0 ? 0 : 1);
