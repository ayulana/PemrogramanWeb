<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_name('LAUNDRYCRAFTY_SID');   // nama sesi khusus: tidak bentrok dengan project lain di localhost
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/koneksi.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s); }
function tgl(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '-'; }

function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void
{
    $sesi = $_SESSION['csrf'] ?? '';
    if ($sesi === '' || !hash_equals($sesi, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Token keamanan (CSRF) tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function user(): ?array
{
    $u = $_SESSION['lc_user'] ?? null;
    return is_array($u) ? $u : null;
}

function require_role(string ...$roles): void
{
    if (!user()) {
        redirect('login.php');
    }
    if (!in_array(user()['role'], $roles, true)) {
        http_response_code(403);
        exit('403 - Akses ditolak untuk peran Anda.');
    }
}

function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flash_show(): string
{
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) {
        $out .= '<div class="alert alert-' . e($type) . ' alert-dismissible fade show" role="alert">' . e($msg)
              . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

function badge_status(string $s): string
{
    $c = ['Proses' => 'warning text-dark', 'Selesai' => 'info text-dark', 'Sudah Diambil' => 'success'][$s] ?? 'secondary';
    return '<span class="badge bg-' . $c . '">' . e($s) . '</span>';
}

function valid_date(string $d): bool
{
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}