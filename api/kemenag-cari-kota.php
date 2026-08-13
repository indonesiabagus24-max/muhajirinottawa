<?php
/**
 * Proxy: Pencarian kode kota/kabupaten Kemenag berdasarkan kata kunci.
 * Params (GET): q (kata kunci, misal "sukoharjo")
 */
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 3) {
    echo json_encode(['status' => false, 'message' => 'Kata kunci minimal 3 karakter.']);
    exit;
}

$url = 'https://api.myquran.com/v2/sholat/kota/cari/' . urlencode($q);
$result = http_get_json($url);

if (isset($result['error'])) {
    http_response_code(502);
    echo json_encode(['status' => false, 'message' => $result['error']]);
    exit;
}

echo json_encode([
    'status' => !empty($result['status']),
    'data'   => $result['data'] ?? [],
]);
