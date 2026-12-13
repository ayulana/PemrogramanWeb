<?php
// Dipakai HANYA jika menjalankan: php -S localhost:8000 router.php  (server bawaan PHP, tanpa Apache)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/api/(.*)$#', $path, $m)) {
    $_GET['route'] = $m[1];
    require __DIR__ . '/api.php';
    return true;
}
return false;