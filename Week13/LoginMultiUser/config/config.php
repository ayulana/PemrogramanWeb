<?php
return [
    'db' => [
        'host' => getenv('PPDB_DB_HOST') ?: 'localhost',
        'name' => getenv('PPDB_DB_NAME') ?: 'ppdb_smk_nusantara',
        'user' => getenv('PPDB_DB_USER') ?: 'root',
        'pass' => getenv('PPDB_DB_PASS') ?: '',
    ],
    'base_url' => getenv('PPDB_BASE') !== false ? getenv('PPDB_BASE') : '/ppdb-v2',
    'app_url'  => getenv('PPDB_APP_URL') ?: 'http://localhost/ppdb-v2',
    'sekolah'  => 'SMK Nusantara',
    'payment' => [
        'mode'         => getenv('PPDB_PAY_MODE') ?: 'simulator',
        'server_key'   => getenv('MIDTRANS_SERVER_KEY') ?: 'SB-Mid-server-ISI-DI-SINI',
        'is_production'=> false,
    ],
    'upload_max_bytes' => 2 * 1024 * 1024,
    'batas_login_gagal' => 5,
];