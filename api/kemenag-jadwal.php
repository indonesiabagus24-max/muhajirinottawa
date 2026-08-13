<?php
/**
 * Proxy: Jadwal sholat harian berdasarkan kode kota/kabupaten Kemenag
 * Sumber data: api.myquran.com (Kemenag Bimas Islam)
 * Params (GET): kode (opsional, default dari profil masjid), tanggal (Y-m-d, opsional = hari ini)
 */
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json; charset=utf-8');

$profil = get_profil($pdo);
$kode = preg_replace('/[^0-9]/', '', $_GET['kode'] ?? $profil['kode_kota_kemenag'] ?? '1610');
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = date('Y-m-d');
}
[$tahun, $bulan, $hari] = explode('-', $tanggal);

$url = "https://api.myquran.com/v2/sholat/jadwal/{$kode}/{$tahun}/{$bulan}/{$hari}";
$result = http_get_json($url);

if (isset($result['error'])) {
    http_response_code(502);
    echo json_encode(['status' => false, 'message' => $result['error']]);
    exit;
}

if (empty($result['status']) || empty($result['data'])) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Jadwal tidak ditemukan untuk kode kota tersebut.']);
    exit;
}

echo json_encode([
    'status' => true,
    'sumber' => 'Kemenag RI (via api.myquran.com)',
    'lokasi' => $result['data']['lokasi'] ?? '-',
    'daerah' => $result['data']['daerah'] ?? '-',
    'jadwal' => $result['data']['jadwal'] ?? null,
]);
