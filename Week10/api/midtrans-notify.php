<?php
// WEBHOOK: URL ini didaftarkan di Midtrans Dashboard -> Settings -> Payment -> Notification URL
// (harus URL publik, mis. lewat ngrok saat development). Midtrans mengirim POST JSON.
require __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit(json_encode(['error' => 'POST only'])); }
$n = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($n)) { http_response_code(400); exit(json_encode(['error' => 'Invalid JSON'])); }
[$ok, $msg, $code] = proses_notifikasi($n);
http_response_code($code);
echo json_encode(['ok' => $ok, 'message' => $msg]);
