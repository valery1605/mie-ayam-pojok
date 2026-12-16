<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ayam Pojok | Dashboard Pesanan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-toolbar {
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px; margin-bottom: 22px;
        }
        .badge-count {
            display: inline-block; background: #e74c3c; color: #fff;
            font-size: 11px; font-weight: 700; padding: 2px 8px;
            border-radius: 10px; margin-left: 6px; min-width: 20px; text-align: center;
        }
        .badge-count.zero { background: #ccc; color: #666; }

        .search-input {
            padding: 9px 14px; border: 1px solid #ebdccf; border-radius: 20px;
            font-size: 13px; width: 200px; outline: none;
            transition: border-color .2s;
        }
        .search-input:focus { border-color: #5c2d1c; }

        .btn-refresh {
            background: #fff; border: 1px solid #5c2d1c; color: #5c2d1c;
            font-weight: 700; padding: 9px 16px; border-radius: 20px;
            cursor: pointer; font-size: 13px; transition: all .2s;
        }
        .btn-refresh:hover { background: #5c2d1c; color: #fff; }

        .card-belum-bayar {
            border: 2px solid #e67e22 !important;
            background: linear-gradient(135deg, #fffdf9, #fff8e6) !important;
            animation: pulseWarning 2s infinite;
        }
        @keyframes pulseWarning {
            0%, 100% { box-shadow: 0 4px 14px rgba(230, 126, 34, 0.15); }
            50% { box-shadow: 0 4px 22px rgba(230, 126, 34, 0.4); }
        }

        .countdown-badge {
            display: inline-block; background: #c0392b; color: #fff;
            font-size: 12px; font-weight: 700; padding: 4px 10px;
            border-radius: 6px; font-family: monospace; margin-bottom: 10px;
        }
        .countdown-badge.safe { background: #2c7be5; }
        .countdown-badge.warning { background: #e67e22; }
        .countdown-badge.danger { background: #c0392b; animation: blink 1s infinite; }
        @keyframes blink { 50% { opacity: 0.5; } }

        .btn-confirm-pay {
            background: #27ae60 !important;
            font-size: 14px !important;
        }
        .btn-confirm-pay:hover { background: #229954 !important; }

        .btn-cancel-order {
            background: #fff !important; border: 1px solid #c0392b !important;
            color: #c0392b !important; font-weight: 700; padding: 9px;
            border-radius: 999px; cursor: pointer; width: 100%;
            margin-top: 8px; font-size: 13px; transition: all .2s;
        }
        .btn-cancel-order:hover { background: #c0392b !important; color: #fff !important; }

        /* Custom Liquid Glass Confirm Modal */
        .glass-confirm-overlay {
            position: fixed; inset: 0; background: rgba(20, 8, 3, 0.52);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 2500; padding: 20px;
        }
        .glass-confirm-overlay.show { display: flex; animation: fadeIn 0.18s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .glass-confirm-card {
            background: linear-gradient(145deg, rgba(255, 253, 249, 0.94), rgba(255, 245, 232, 0.88));
            backdrop-filter: blur(28px) saturate(200%);
            -webkit-backdrop-filter: blur(28px) saturate(200%);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 26px;
            padding: 28px 24px 22px 24px;
            max-width: 400px; width: 100%;
            text-align: center;
            box-shadow: 0 24px 55px rgba(38, 16, 8, 0.3), inset 0 1px 2px rgba(255, 255, 255, 1);
            animation: popUp 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes popUp { from { transform: translateY(16px) scale(0.96); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
        .glass-confirm-icon { font-size: 44px; display: block; margin-bottom: 10px; }
        .glass-confirm-title { font-family: 'Playfair Display', serif; color: #261008; font-size: 21px; margin: 0 0 8px 0; }
        .glass-confirm-msg { color: #5c483d; font-size: 14px; line-height: 1.55; margin: 0 0 22px 0; }
        .glass-confirm-actions { display: flex; gap: 10px; }
        .glass-confirm-actions button { flex: 1; padding: 11px 16px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .btn-modal-batal {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(92, 45, 28, 0.25);
            color: #5c2d1c;
        }
        .btn-modal-batal:hover { background: #fff; }
        .btn-modal-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b) !important;
            color: #fff !important;
            border: none;
        }

        /* Glass Toast */
        #glass-toast {
            position: fixed; top: 24px; right: 20px; z-index: 3000;
            background: linear-gradient(135deg, rgba(46, 20, 10, 0.88), rgba(28, 11, 5, 0.94));
            backdrop-filter: blur(18px); border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff; padding: 12px 20px; border-radius: 999px;
            font-size: 13.5px; font-weight: 600;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
            opacity: 0; transform: translateY(-14px); pointer-events: none;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #glass-toast.show { opacity: 1; transform: translateY(0); }

        @media (max-width: 600px) {
            .search-input { width: 100%; }
            .dashboard-toolbar { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body class="admin-body">

    <div id="glass-toast">✨ Berhasil diperbarui</div>

    <!-- Custom Liquid Glass Confirm Modal (Pengganti confirm browser) -->
    <div id="glass-confirm-overlay" class="glass-confirm-overlay">
        <div class="glass-confirm-card">
            <span class="glass-confirm-icon" id="confirm-icon">💰</span>
            <h4 class="glass-confirm-title" id="confirm-title">Konfirmasi</h4>
            <p class="glass-confirm-msg" id="confirm-msg">Apakah Anda yakin?</p>
            <div class="glass-confirm-actions">
                <button type="button" class="btn-modal-batal" onclick="tutupGlassConfirm(false)">Batal</button>
                <button type="button" class="btn-save" id="confirm-ok-btn" onclick="tutupGlassConfirm(true)">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <header class="admin-header">
        <h2>Dashboard Kasir &amp; Dapur</h2>
        <p>Mie Ayam Pojok &mdash; Pantau pesanan secara real-time</p>
    </header>

    <main class="admin-main" style="max-width: 1100px;">

        <div class="dashboard-toolbar">
            <div class="dashboard-filter" id="filter-tabs">
                <button type="button" class="active" data-filter="belum_bayar">
                    💰 Belum Bayar <span class="badge-count zero" id="count-belum">0</span>
                </button>
                <button type="button" data-filter="aktif">
                    🍳 Pesanan Aktif <span class="badge-count zero" id="count-aktif">0</span>
                </button>
                <button type="button" data-filter="selesai">✅ Selesai</button>
                <button type="button" data-filter="semua">📋 Semua</button>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <input type="text" id="search-order" class="search-input" placeholder="🔍 Cari kode / nama...">
                <button type="button" onclick="muatUlangDashboard()" class="btn-refresh">🔄 Muat Ulang</button>
            </div>
        </div>

        <div class="dashboard-order-grid" id="order-grid"></div>
        <p id="empty-state" style="text-align:center; color:#999; padding:40px 0; display:none;">
            Belum ada pesanan untuk kategori ini.
        </p>

    </main>

    <script>
        let filterAktif = 'belum_bayar';
        let semuaOrder = [];
        let searchQuery = '';
        let confirmResolver = null;
        let toastTimer = null;

        const formatIDR = (num) =>
            new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);

        function tampilkanToast(pesan) {
            const el = document.getElementById('glass-toast');
            el.textContent = pesan;
            el.classList.add('show');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.remove('show'), 2300);
        }

        function tampilkanGlassConfirm({ judul, pesan, ikon = '❓', teksOk = 'Ya, Lanjutkan', danger = false }) {
            return new Promise((resolve) => {
                confirmResolver = resolve;
                document.getElementById('confirm-icon').textContent = ikon;
                document.getElementById('confirm-title').textContent = judul;
                document.getElementById('confirm-msg').textContent = pesan;

                const okBtn = document.getElementById('confirm-ok-btn');
                okBtn.textContent = teksOk;
                okBtn.className = danger ? 'btn-modal-danger' : 'btn-save';

                document.getElementById('glass-confirm-overlay').classList.add('show');
            });
        }

        function tutupGlassConfirm(hasil) {
            document.getElementById('glass-confirm-overlay').classList.remove('show');
            if (confirmResolver) {
                confirmResolver(hasil);
                confirmResolver = null;
            }
        }

        function formatWaktu(iso) {
            if (!iso) return '-';
            return new Date(iso).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }

        function labelStatusPesanan(s) {
            return { baru: 'Baru', diproses: 'Diproses', selesai: 'Selesai' }[s] || s;
        }
        function labelStatusBayar(s) {
            return { menunggu: 'Menunggu Bayar', lunas: 'Lunas', gagal: 'Dibatalkan' }[s] || s;
        }

        function hitungSisaWaktu(dibuatPada) {
            if (!dibuatPada) return { sisa: 900, teks: '15:00' };
            const expired = new Date(new Date(dibuatPada).getTime() + 15 * 60 * 1000);
            const sisa = Math.max(0, Math.floor((expired - Date.now()) / 1000));
            const m = Math.floor(sisa / 60).toString().padStart(2, '0');
            const s = (sisa % 60).toString().padStart(2, '0');
            return { sisa, teks: `${m}:${s}` };
        }

        function renderKartuOrder(order) {
            const items = Array.isArray(order.items) ? order.items : [];
            const itemsHtml = items.length > 0
                ? items.map(function (i) {
                    return `<div style="display:flex; justify-content:space-between; font-size:13px; padding:2px 0;">
                                <span>${i.nama_produk} x${i.jumlah}</span><span>${formatIDR(i.subtotal)}</span>
                            </div>`;
                }).join('')
                : `<div style="font-size:12px; color:#999;">Detail item tidak tersedia</div>`;

            let tombolAksi = '';

            if (order.status_pembayaran === 'menunggu') {
                tombolAksi = `
                    <button class="btn-save btn-confirm-pay" style="width:100%; padding:11px;"
                        onclick="konfirmasiBayar(${order.id})">
                        💰 Konfirmasi Sudah Bayar
                    </button>
                    <button class="btn-cancel-order" onclick="batalkanOrder(${order.id})">
                        ❌ Batalkan Pesanan
                    </button>
                `;
            } else if (order.status_pembayaran === 'gagal') {
                tombolAksi = `<p style="text-align:center; color:#c0392b; font-size:12px; font-weight:700; margin:0;">Pesanan Dibatalkan</p>`;
            } else if (order.status_pesanan === 'baru') {
                tombolAksi = `<button class="btn-save" style="width:100%; padding:9px;"
                    onclick="ubahStatusOrder(${order.id}, 'diproses')">🍳 Tandai Diproses</button>`;
            } else if (order.status_pesanan === 'diproses') {
                tombolAksi = `<button class="btn-save" style="width:100%; padding:9px; background-color:#1e7e34;"
                    onclick="ubahStatusOrder(${order.id}, 'selesai')">✅ Tandai Selesai</button>`;
            }

            let countdownHtml = '';
            if (order.status_pembayaran === 'menunggu') {
                const { sisa, teks } = hitungSisaWaktu(order.dibuat_pada);
                let cls = 'safe';
                if (sisa < 3 * 60) cls = 'danger';
                else if (sisa < 8 * 60) cls = 'warning';

                countdownHtml = `<div class="countdown-badge ${cls}" data-order-id="${order.id}">
                    ⏱️ ${teks}
                </div>`;
            }

            const cardClass = order.status_pembayaran === 'menunggu' ? 'dashboard-order-card card-belum-bayar' : 'dashboard-order-card';

            return `
                <div class="${cardClass}">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <h3 style="margin:0; color:#5c2d1c; font-size:17px;">#${order.id} — ${order.nama_pelanggan || 'Tanpa Nama'}</h3>
                        <span style="font-size:11px; color:#999;">${formatWaktu(order.dibuat_pada)}</span>
                    </div>

                    ${countdownHtml}

                    <div style="margin-bottom:8px;">
                        <span class="status-pill status-${order.status_pesanan}">${labelStatusPesanan(order.status_pesanan)}</span>
                        <span class="status-pill status-${order.status_pembayaran}">${labelStatusBayar(order.status_pembayaran)}</span>
                    </div>

                    <div style="margin: 10px 0; padding: 10px; background: #fafafa; border-radius: 6px;">
                        ${itemsHtml}
                    </div>

                    <div style="font-weight:700; color:#5c2d1c; border-top:1px dashed #ebdccf; padding-top:8px; margin-bottom:12px; display:flex; justify-content:space-between;">
                        <span>Total</span>
                        <span>${formatIDR(order.total_harga)}</span>
                    </div>

                    ${tombolAksi}
                </div>
            `;
        }

        function terapkanFilterDashboard() {
            let hasil = semuaOrder;

            if (filterAktif === 'belum_bayar') {
                hasil = semuaOrder.filter((o) => o.status_pembayaran === 'menunggu');
            } else if (filterAktif === 'aktif') {
                hasil = semuaOrder.filter((o) =>
                    o.status_pembayaran === 'lunas' && o.status_pesanan !== 'selesai'
                );
            } else if (filterAktif === 'selesai') {
                hasil = semuaOrder.filter((o) => o.status_pesanan === 'selesai');
            }

            if (searchQuery) {
                const q = searchQuery.toLowerCase();
                hasil = hasil.filter((o) =>
                    String(o.id).includes(q) ||
                    (o.nama_pelanggan || '').toLowerCase().includes(q)
                );
            }

            const countBelum = semuaOrder.filter((o) => o.status_pembayaran === 'menunggu').length;
            const countAktif = semuaOrder.filter((o) =>
                o.status_pembayaran === 'lunas' && o.status_pesanan !== 'selesai'
            ).length;

            const elBelum = document.getElementById('count-belum');
            elBelum.textContent = countBelum;
            elBelum.classList.toggle('zero', countBelum === 0);

            const elAktif = document.getElementById('count-aktif');
            elAktif.textContent = countAktif;
            elAktif.classList.toggle('zero', countAktif === 0);

            const grid = document.getElementById('order-grid');
            const empty = document.getElementById('empty-state');

            if (hasil.length === 0) {
                grid.innerHTML = '';
                empty.style.display = 'block';
                empty.textContent = searchQuery
                    ? `Tidak ada hasil untuk "${searchQuery}".`
                    : 'Belum ada pesanan untuk kategori ini.';
            } else {
                empty.style.display = 'none';
                grid.innerHTML = hasil.map(renderKartuOrder).join('');
            }
        }

        function tickCountdown() {
            document.querySelectorAll('.countdown-badge').forEach((el) => {
                const id = parseInt(el.dataset.orderId);
                const order = semuaOrder.find((o) => o.id === id);
                if (!order) return;

                const { sisa, teks } = hitungSisaWaktu(order.dibuat_pada);
                el.textContent = `⏱️ ${teks}`;
                el.classList.remove('safe', 'warning', 'danger');

                if (sisa < 3 * 60) el.classList.add('danger');
                else if (sisa < 8 * 60) el.classList.add('warning');
                else el.classList.add('safe');
            });
        }

        async function muatUlangDashboard() {
            try {
                const res = await fetch('order-service.php?expire=1');
                const data = await res.json();
                semuaOrder = Array.isArray(data) ? data : [];
                terapkanFilterDashboard();
            } catch (err) {
                console.error('Gagal memuat pesanan:', err);
            }
        }

        async function konfirmasiBayar(id) {
            const setuju = await tampilkanGlassConfirm({
                ikon: '💰',
                judul: 'Konfirmasi Pembayaran',
                pesan: `Konfirmasi bahwa pesanan #${id} sudah dibayar lunas di kasir?`,
                teksOk: 'Ya, Sudah Bayar'
            });
            if (!setuju) return;

            const res = await fetch('order-service.php', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, action: 'payment', status: 'lunas' })
            });
            const json = await res.json();
            if (json.success) {
                tampilkanToast(`✅ Pembayaran pesanan #${id} dikonfirmasi!`);
                await muatUlangDashboard();
                filterAktif = 'aktif';
                document.querySelectorAll('#filter-tabs button').forEach((b) => {
                    b.classList.toggle('active', b.dataset.filter === 'aktif');
                });
                terapkanFilterDashboard();
            }
        }

        async function batalkanOrder(id) {
            const setuju = await tampilkanGlassConfirm({
                ikon: '⚠️',
                judul: 'Batalkan Pesanan?',
                pesan: `Yakin ingin membatalkan pesanan #${id}? Tindakan ini tidak dapat dibatalkan.`,
                teksOk: 'Ya, Batalkan',
                danger: true
            });
            if (!setuju) return;

            const res = await fetch('order-service.php', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, action: 'payment', status: 'gagal' })
            });
            const json = await res.json();
            if (json.success) {
                tampilkanToast(`❌ Pesanan #${id} dibatalkan.`);
                await muatUlangDashboard();
            }
        }

        async function ubahStatusOrder(id, statusBaru) {
            const res = await fetch('order-service.php', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, action: 'order', status: statusBaru })
            });
            const json = await res.json();
            if (json.success) {
                tampilkanToast(statusBaru === 'selesai' ? `🎉 Pesanan #${id} selesai!` : `🍳 Pesanan #${id} sedang diproses`);
                await muatUlangDashboard();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#filter-tabs button').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('#filter-tabs button').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    filterAktif = btn.dataset.filter;
                    terapkanFilterDashboard();
                });
            });

            document.getElementById('search-order').addEventListener('input', function (e) {
                searchQuery = e.target.value.trim();
                terapkanFilterDashboard();
            });

            muatUlangDashboard();
            setInterval(muatUlangDashboard, 10000);
            setInterval(tickCountdown, 1000);
        });
    </script>
</body>
</html>