<?php
/**
 * Proxy: Jadwal sholat berdasarkan koordinat GPS pengguna.
 * Alur: koordinat -> reverse geocode (OpenStreetMap Nominatim) untuk menemukan
 * nama kabupaten/kota -> dicocokkan ke database kota Kemenag (api.myquran.com)
 * -> ambil jadwal sholat harian kota tersebut.
 * Params (GET): lat, lon, tanggal (opsional, Y-m-d)
 */
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json; charset=utf-8');

$lat = $_GET['lat'] ?? null;
$lon = $_GET['lon'] ?? null;
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = date('Y-m-d');
}

if (!is_numeric($lat) || !is_numeric($lon)) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Koordinat lat/lon tidak valid.']);
    exit;
}
$lat = (float)$lat;
$lon = (float)$lon;

// 1) Reverse geocode via Nominatim OSM untuk mendapatkan nama kabupaten/kota
$geoUrl = "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat={$lat}&lon={$lon}&zoom=10&accept-language=id";
$geo = http_get_json($geoUrl);

if (isset($geo['error']) || empty($geo['address'])) {
    http_response_code(502);
    echo json_encode(['status' => false, 'message' => 'Tidak dapat mendeteksi lokasi dari koordinat Anda. Coba lagi.']);
    exit;
}
$addr = $geo['address'];
$kotaKab = $addr['city'] ?? $addr['county'] ?? $addr['regency'] ?? $addr['town'] ?? $addr['municipality'] ?? null;
$namaLokasiFull = $geo['display_name'] ?? '';

if (empty($kotaKab)) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Nama kabupaten/kota tidak ditemukan dari koordinat Anda.']);
    exit;
}

// Bersihkan prefix umum agar pencarian lebih akurat (Kabupaten/Kota)
$keyword = preg_replace('/^(Kabupaten|Kota|Regency|City)\s+/i', '', $kotaKab);

// 2) Cari kode kota di database Kemenag (api.myquran.com)
$searchUrl = 'https://api.myquran.com/v2/sholat/kota/cari/' . urlencode($keyword);
$search = http_get_json($searchUrl);

if (isset($search['error']) || empty($search['status']) || empty($search['data'][0]['id'])) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => "Kota/kabupaten \"$keyword\" belum terdaftar di database Kemenag."]);
    exit;
}
$kodeKota = $search['data'][0]['id'];
$lokasiResmi = $search['data'][0]['lokasi'] ?? $keyword;

// 3) Ambil jadwal sholat harian untuk kode kota tersebut
[$tahun, $bulan, $hari] = explode('-', $tanggal);
$jadwalUrl = "https://api.myquran.com/v2/sholat/jadwal/{$kodeKota}/{$tahun}/{$bulan}/{$hari}";
$jadwal = http_get_json($jadwalUrl);

if (isset($jadwal['error']) || empty($jadwal['status']) || empty($jadwal['data']['jadwal'])) {
    http_response_code(502);
    echo json_encode(['status' => false, 'message' => 'Gagal mengambil jadwal sholat untuk lokasi Anda.']);
    exit;
}

echo json_encode([
    'status' => true,
    'sumber' => 'Kemenag RI (via api.myquran.com), lokasi dideteksi dari GPS',
    'lokasi_terdeteksi' => $namaLokasiFull,
    'lokasi_kemenag' => $lokasiResmi,
    'daerah' => $jadwal['data']['daerah'] ?? '-',
    'jadwal' => $jadwal['data']['jadwal'],
]);
