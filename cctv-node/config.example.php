<?php
/**
 * Konfigurasi CCTV Node (salin ke config.php dan ganti kunci rahasia).
 */

if (!defined('SECRET_KEY')) {
    define('SECRET_KEY', 'CHANGE_ME_USE_64_CHAR_RANDOM_HEX_SECRET_KEY');
}
if (!defined('CLEANUP_TOKEN')) {
    define('CLEANUP_TOKEN', 'CHANGE_ME_USE_64_CHAR_RANDOM_CLEANUP_TOKEN');
}
if (!defined('ALLOWED_ORIGIN')) {
    define('ALLOWED_ORIGIN', 'https://office.visiyosindo.id');
}
if (!defined('SNAP_DIR')) {
    define('SNAP_DIR', __DIR__ . '/snap');
}
if (!defined('ARCHIVE_INTERVAL_SEC')) {
    define('ARCHIVE_INTERVAL_SEC', 300); // 5 menit
}
if (!defined('ARCHIVE_MAX_DAYS')) {
    define('ARCHIVE_MAX_DAYS', 7);
}
if (!defined('ARCHIVE_MAX_MB')) {
    define('ARCHIVE_MAX_MB', 500);
}
