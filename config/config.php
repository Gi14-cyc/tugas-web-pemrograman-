<?php
/**
 * CONFIG UTAMA - BASE URL & PATH
 * Dipakai di localhost (XAMPP/Laragon) maupun hosting (InfinityFree).
 */

// Jika ingin menetapkan manual, isi di sini. Contoh:
// $base_url_manual = "https://namasitus.infinityfreeapp.com/";
// $base_url_manual = "http://localhost/newsportal/";
// Kosongkan ("") agar terdeteksi otomatis.
$base_url_manual = "";

// Path fisik (server) folder project & folder upload
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)) . '/');
}
if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', ROOT_PATH . 'uploads/');
}

// URL dasar website
if (!defined('BASE_URL')) {
    if ($base_url_manual !== "") {
        define('BASE_URL', rtrim($base_url_manual, '/') . '/');
    } else {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || (($_SERVER['SERVER_PORT'] ?? '') == 443);
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $root = rtrim(str_replace('\\', '/', realpath(dirname(__DIR__))), '/');
        $docroot = rtrim(str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');

        $path = '';
        if ($docroot !== '' && strpos($root, $docroot) === 0) {
            $path = substr($root, strlen($docroot));
        }
        define('BASE_URL', $scheme . '://' . $host . rtrim($path, '/') . '/');
    }
}

/** URL lengkap ke sebuah file/halaman. Contoh: base_url('detail.php?id=1') */
function base_url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

/** URL gambar di folder uploads (nama file otomatis di-encode: spasi, kurung, dll) */
function upload_url($file = '')
{
    return BASE_URL . 'uploads/' . rawurlencode((string) $file);
}

/** Redirect ke halaman di dalam website */
function redirect($path = '')
{
    header("Location: " . base_url($path));
    exit;
}
