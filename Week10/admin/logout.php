<?php
require __DIR__ . '/../includes/bootstrap.php';
if (auth_user()) audit('logout');
$_SESSION = [];
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
header('Location: ' . url('admin/login.php'));
