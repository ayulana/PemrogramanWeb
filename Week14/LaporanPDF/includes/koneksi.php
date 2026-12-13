<?php
$cfgDb = (require __DIR__ . '/../config/config.php')['db'];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $connect = mysqli_connect($cfgDb['host'], $cfgDb['user'], $cfgDb['pass'], $cfgDb['name']);
    mysqli_set_charset($connect, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('[PPDB-PDF] ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal.');
}