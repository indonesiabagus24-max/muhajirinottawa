// ============================================================
// Masjid Muhajirin Ottawa — main.js
// ============================================================

const BASE_URL_JS = document.body.dataset.baseUrl || '';

/* ---------- Jadwal sholat berbasis lokasi masjid (default) ---------- */
async function loadJadwalMasjid(targetPrefix = 'masjid') {
    const box = document.getElementById(`jadwal-${targetPrefix}`);
    if (!box) return;
    try {
        const res = await fetch(`${BASE_URL_JS}/api/kemenag-jadwal.php`);
        const data = await res.json();
        if (!data.status) throw new Error(data.message || 'Gagal memuat jadwal');
        renderJadwal(targetPrefix, data.jadwal, data.lokasi);
        highlightNextPrayer(data.jadwal);
    } catch (err) {
        box.querySelectorAll('.jam').forEach(el => el.textContent = '--:--');
        const info = document.getElementById(`${targetPrefix}-info`);
        if (info) info.textContent = 'Jadwal sementara tidak tersedia.';
    }
}

/* ---------- Jadwal sholat berbasis GPS user ---------- */
function loadJadwalGPS() {
    const status = document.getElementById('gps-status');
    const box = document.getElementById('jadwal-gps');
    if (!navigator.geolocation) {
        if (status) status.innerHTML = '<span class="text-danger">Browser Anda tidak mendukung deteksi lokasi.</span>';
        return;
    }
    if (status) status.innerHTML = '<span class="text-warning"><i class="bi bi-hourglass-split"></i> Mendeteksi lokasi Anda...</span>';

    navigator.geolocation.getCurrentPosition(async (pos) => {
        const { latitude, longitude } = pos.coords;
        try {
            const res = await fetch(`${BASE_URL_JS}/api/gps-jadwal.php?lat=${latitude}&lon=${longitude}`);
            const data = await res.json();
            if (!data.status) throw new Error(data.message);
            renderJadwal('gps', data.jadwal, data.lokasi_kemenag);
            if (status) status.innerHTML = `<i class="bi bi-geo-alt-fill text-success"></i> Lokasi: <strong>${data.lokasi_kemenag}</strong>`;
            if (box) box.classList.remove('d-none');
        } catch (err) {
            if (status) status.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> ${err.message || 'Gagal memuat jadwal lokasi Anda.'}</span>`;
        }
    }, (err) => {
        let msg = 'Gagal mendeteksi lokasi.';
        if (err.code === 1) msg = 'Izin lokasi ditolak. Aktifkan izin lokasi di browser Anda untuk melihat jadwal sesuai posisi Anda.';
        if (status) status.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> ${msg}</span>`;
    }, { enableHighAccuracy: true, timeout: 10000 });
}

function renderJadwal(prefix, jadwal, lokasiLabel) {
    if (!jadwal) return;
    const map = {
        imsak: jadwal.imsak, subuh: jadwal.subuh, terbit: jadwal.terbit,
        dhuha: jadwal.dhuha, dzuhur: jadwal.dzuhur, ashar: jadwal.ashar,
        maghrib: jadwal.maghrib, isya: jadwal.isya
    };
    Object.keys(map).forEach(key => {
        const el = document.getElementById(`${prefix}-${key}`);
        if (el) el.textContent = map[key] || '--:--';
    });
    const info = document.getElementById(`${prefix}-info`);
    if (info && lokasiLabel) info.textContent = lokasiLabel;
}

/* ---------- Highlight waktu sholat berikutnya + countdown ---------- */
function highlightNextPrayer(jadwal) {
    if (!jadwal) return;
    const order = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
    const now = new Date();
    const nowMinutes = now.getHours() * 60 + now.getMinutes();

    let next = null;
    for (const key of order) {
        if (!jadwal[key]) continue;
        const [h, m] = jadwal[key].split(':').map(Number);
        const mins = h * 60 + m;
        if (mins > nowMinutes) { next = { key, mins }; break; }
    }
    if (!next) next = { key: order[0], mins: (() => { const [h,m] = jadwal[order[0]].split(':').map(Number); return h*60+m; })() };

    document.querySelectorAll('.prayer-item').forEach(el => el.classList.remove('border', 'border-warning'));
    const nextEl = document.getElementById(`prayer-box-${next.key}`);
    if (nextEl) nextEl.classList.add('border', 'border-warning');

    const label = document.getElementById('next-prayer-label');
    if (label) {
        const names = { subuh: 'Subuh', dzuhur: 'Dzuhur', ashar: 'Ashar', maghrib: 'Maghrib', isya: 'Isya' };
        label.textContent = `Waktu sholat berikutnya: ${names[next.key]}`;
    }
}

/* ---------- Guestbook char counter ---------- */
function initGuestbookCounter() {
    const textarea = document.getElementById('pesan');
    const counter = document.getElementById('pesan-counter');
    if (!textarea || !counter) return;
    const max = 500;
    const update = () => { counter.textContent = `${textarea.value.length}/${max}`; };
    textarea.addEventListener('input', update);
    update();
}

/* ---------- Init ---------- */
document.addEventListener('DOMContentLoaded', () => {
    loadJadwalMasjid('masjid');
    initGuestbookCounter();

    const gpsBtn = document.getElementById('btn-gps');
    if (gpsBtn) gpsBtn.addEventListener('click', loadJadwalGPS);

    // Auto refresh setiap 5 menit
    setInterval(() => loadJadwalMasjid('masjid'), 5 * 60 * 1000);
});
