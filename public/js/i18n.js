/**
 * CargoTrace EN <-> ID (Bahasa Indonesia) Client-Side Translator.
 * Persists user preference in localStorage ('cargotrace_lang').
 */
(function () {
    const DICT_ID = {
        'Main Menu': 'Menu Utama',
        'Management': 'Manajemen',
        'Dashboard': 'Dasbor',
        'Shipments': 'Pengiriman',
        'Tracking': 'Pelacakan',
        'Exceptions': 'Kendala / Eksepsi',
        'Notifications': 'Notifikasi',
        'Carriers': 'Kurir / Ekspedisi',
        'Locations': 'Lokasi',
        'User Management': 'Manajemen Pengguna',
        'Audit Logs': 'Log Audit',
        'Settings': 'Pengaturan',
        'Account': 'Akun',
        'My Profile': 'Profil Saya',
        'Delay Rules': 'Aturan Keterlambatan',
        'Logout': 'Keluar',
        'Global Shipment Visibility & Tracking Platform': 'Platform Visibilitas & Pelacakan Pengiriman Global',
        'Global Shipment Visibility & Tracking Platform. Track, monitor, and manage your shipments around the world.': 'Platform Visibilitas & Pelacakan Pengiriman Global. Lacak, pantau, dan kelola pengiriman Anda di seluruh dunia.',
        'Welcome to': 'Selamat Datang di',
        'Track Shipment →': 'Lacak Pengiriman →',
        'Total Shipments': 'Total Pengiriman',
        'Delivered': 'Terkirim',
        'In Transit': 'Dalam Perjalanan',
        'Pending': 'Menunggu',
        'Shipment Route Overview': 'Ringkasan Rute Pengiriman',
        '• Live Tracking': '• Pelacakan Langsung',
        'Recent Shipments': 'Pengiriman Terbaru',
        'View All →': 'Lihat Semua →',
        'Shipment Number': 'Nomor Resi',
        'Customer': 'Pelanggan',
        'Carrier': 'Kurir',
        'Origin': 'Asal',
        'Destination': 'Tujuan',
        'Status': 'Status',
        'Shipment Performance': 'Performa Pengiriman',
        'Shipment Status': 'Status Pengiriman',
        'Total': 'Total',
        '🌍 Destination Weather Forecast': '🌍 Prediksi Cuaca Tujuan',
        'Destination Weather Forecast': 'Prediksi Cuaca Tujuan',
        'Temperature': 'Suhu',
        'Wind Speed': 'Kecepatan Angin',
        'Condition': 'Kondisi',
        'Clear Sky': 'Cerah',
        'Partly Cloudy': 'Berawan Sebagian',
        'Foggy': 'Berkabut',
        'Rainy': 'Hujan',
        'Snowy': 'Bersalju',
        'Thunderstorm': 'Badai Petir',
        'Variable Conditions': 'Cuaca Berubah-ubah',
        'Last 7 Days': '7 Hari Terakhir',
        'Last 30 Days': '30 Hari Terakhir',
        'Last 90 Days': '90 Hari Terakhir',
        'Shipment Tracking': 'Pelacakan Pengiriman',
        'Search by shipment number and inspect live route & timeline': 'Cari berdasarkan nomor resi dan lihat rute & linimasa langsung',
        'Tracking Timeline': 'Linimasa Pelacakan',
        'Hub Locations Map': 'Peta Lokasi Hub',
        'Add Location': 'Tambah Lokasi',
        'Add New Location': 'Tambah Lokasi Baru',
        'Save Location': 'Simpan Lokasi',
        'Cancel': 'Batal',
        'Search': 'Cari',
        'Reset': 'Reset',
        'City': 'Kota',
        'Country': 'Negara',
        'Address': 'Alamat',
        'Coordinates': 'Koordinat',
        'Actions': 'Aksi',
        'Edit': 'Ubah',
        'Delete': 'Hapus',
        'No shipments yet.': 'Belum ada pengiriman.',
        'No locations found.': 'Lokasi tidak ditemukan.'
    };

    const REVERSE_EN = {};
    Object.keys(DICT_ID).forEach(k => { REVERSE_EN[DICT_ID[k]] = k; });

    function getLang() {
        return localStorage.getItem('cargotrace_lang') || 'en';
    }

    function applyTranslations(lang) {
        const map = lang === 'id' ? DICT_ID : REVERSE_EN;
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
        let node;
        while ((node = walker.nextNode())) {
            if (!node.parentElement) continue;
            const tag = node.parentElement.tagName;
            if (tag === 'SCRIPT' || tag === 'STYLE') continue;
            const raw = node.nodeValue;
            const trimmed = raw.trim();
            if (!trimmed) continue;
            if (map[trimmed]) {
                node.nodeValue = raw.replace(trimmed, map[trimmed]);
            }
        }

        // Placeholders
        document.querySelectorAll('input[placeholder]').forEach(inp => {
            if (!inp.dataset.origPh) inp.dataset.origPh = inp.placeholder;
            if (lang === 'id') {
                if (inp.dataset.origPh.includes('Search tracking number')) {
                    inp.placeholder = 'Cari nomor resi... (mis. CT123456)';
                } else if (inp.dataset.origPh.includes('Search city or country')) {
                    inp.placeholder = 'Cari kota atau negara...';
                } else if (inp.dataset.origPh.includes('Enter Shipment Number')) {
                    inp.placeholder = 'Masukkan Nomor Resi (mis. CT-2026-001)';
                }
            } else {
                inp.placeholder = inp.dataset.origPh;
            }
        });

        // Update toggle buttons UI
        document.querySelectorAll('[data-lang-btn]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.langBtn === lang);
        });
    }

    window.setCargoLang = function (lang) {
        localStorage.setItem('cargotrace_lang', lang);
        applyTranslations(lang);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const lang = getLang();
        if (lang === 'id') {
            applyTranslations('id');
        } else {
            document.querySelectorAll('[data-lang-btn]').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.langBtn === 'en');
            });
        }
    });
})();
