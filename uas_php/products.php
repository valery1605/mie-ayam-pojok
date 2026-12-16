<?php
require_once __DIR__ . '/promo-service.php';

$daftarMenuTersedia = getAllProducts();
$todayPromo = getTodayPromo();

function formatRupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

$kategoriList = [];
if (is_array($daftarMenuTersedia)) {
    foreach ($daftarMenuTersedia as $m) {
        if (!empty($m['kategori'])) {
            $kat = trim((string) $m['kategori']);
            if (!in_array($kat, $kategoriList, true)) {
                $kategoriList[] = $kat;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warkop Pojok | Menu & Pesan Online</title>
    <link rel="stylesheet" href="style.css">
    <style>
        #menu-loader {
            text-align: center;
            padding: 55px 20px;
            transition: opacity 0.3s ease;
        }
        #menu-loader .utensils-icon {
            font-size: 62px;
            display: inline-block;
            animation: spinSlowUtensils 1.4s infinite ease-in-out;
        }
        #menu-loader p {
            color: #5c2d1c;
            font-weight: 700;
            font-size: 16px;
            margin-top: 14px;
        }

        .menu-toolbar {
            max-width: 860px;
            margin: 0 auto 26px auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .search-track-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-glass-wrap {
            flex: 1;
            min-width: 220px;
            position: relative;
        }
        .search-glass-wrap input {
            width: 100%;
            padding: 12px 18px 12px 42px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            font-family: inherit;
            font-size: 14px;
            color: #2b1810;
            box-shadow: 0 6px 20px rgba(56, 24, 12, 0.06), inset 0 1px 1px rgba(255, 255, 255, 0.9);
            transition: all 0.25s ease;
        }
        .search-glass-wrap input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.92);
            border-color: #5c2d1c;
            box-shadow: 0 0 0 4px rgba(92, 45, 28, 0.12);
        }
        .search-glass-wrap .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            pointer-events: none;
        }
        .btn-track-order {
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.9);
            color: #5c2d1c;
            font-weight: 700;
            font-size: 13.5px;
            padding: 12px 18px;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(56, 24, 12, 0.08), inset 0 1px 1px rgba(255, 255, 255, 0.95);
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-track-order:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
        }
        .history-badge {
            background: #5c2d1c;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            min-width: 20px;
            text-align: center;
        }

        .category-pills {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .cat-pill {
            background: rgba(255, 255, 255, 0.56);
            border: 1px solid rgba(255, 255, 255, 0.85);
            color: #5c2d1c;
            font-weight: 600;
            font-size: 13px;
            padding: 8px 18px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(56, 24, 12, 0.05);
        }
        .cat-pill:hover {
            background: rgba(255, 255, 255, 0.85);
            transform: translateY(-1px);
        }
        .cat-pill.active {
            background: linear-gradient(135deg, rgba(112, 53, 32, 0.92), rgba(56, 24, 12, 0.96));
            color: #fff;
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 6px 16px rgba(56, 24, 12, 0.22);
        }

        .promo-strip-glass {
            max-width: 860px;
            margin: 0 auto 28px auto;
            background: linear-gradient(135deg, rgba(255, 247, 228, 0.82), rgba(255, 232, 194, 0.68));
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border: 1.5px solid rgba(243, 156, 18, 0.45);
            padding: 16px 24px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 10px 26px rgba(181, 69, 27, 0.09), inset 0 1px 1px rgba(255, 255, 255, 0.92);
        }
        .promo-strip-badge {
            display: inline-block;
            background: linear-gradient(135deg, #f39c12, #d35400);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 11px;
            border-radius: 999px;
            margin-bottom: 5px;
            letter-spacing: 0.4px;
        }

        #glass-toast {
            position: fixed;
            top: 96px;
            right: 20px;
            z-index: 1200;
            background: linear-gradient(135deg, rgba(46, 20, 10, 0.86), rgba(28, 11, 5, 0.92));
            backdrop-filter: blur(18px) saturate(190%);
            -webkit-backdrop-filter: blur(18px) saturate(190%);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            padding: 12px 20px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            transform: translateY(-14px) scale(0.95);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #glass-toast.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .track-result-card {
            margin-top: 14px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            padding: 15px 16px;
            text-align: left;
            box-shadow: 0 8px 20px rgba(56, 24, 12, 0.08);
        }

        /* Pilihan Metode Bayar di Step 2 */
        .payment-method-section {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px dashed rgba(92, 45, 28, 0.2);
        }
        .payment-method-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #5c2d1c;
            margin-bottom: 10px;
        }
        .payment-method-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .payment-method-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 13px 10px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.72);
            border: 2px solid rgba(92, 45, 28, 0.16);
            cursor: pointer;
            transition: all 0.22s ease;
            position: relative;
        }
        .payment-method-card:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
        }
        .payment-method-card.selected {
            background: linear-gradient(145deg, rgba(255, 248, 232, 0.98), rgba(255, 237, 204, 0.92));
            border-color: #b5451b;
            box-shadow: 0 8px 20px rgba(181, 69, 27, 0.16);
        }
        .payment-method-card .pm-icon {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .payment-method-card .pm-title {
            font-weight: 800;
            font-size: 13.5px;
            color: #261008;
        }
        .payment-method-card .pm-sub {
            font-size: 11px;
            color: #77655a;
            margin-top: 2px;
        }
        .payment-method-card .pm-check {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #27ae60;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .payment-method-card.selected .pm-check {
            display: flex;
        }

        /* QRIS Box Styling */
        .qris-box-glass {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(255, 249, 240, 0.88));
            border: 1.5px solid rgba(92, 45, 28, 0.18);
            border-radius: 20px;
            padding: 16px;
            text-align: center;
            margin-bottom: 14px;
            box-shadow: 0 10px 25px rgba(56, 24, 12, 0.07);
        }
        .qris-header-tag {
            display: inline-block;
            background: #261008;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .qris-img-frame {
            background: #fff;
            padding: 10px;
            border-radius: 16px;
            display: inline-block;
            border: 1px solid #eadbc8;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }
        .qris-img-frame img {
            width: 185px;
            height: 185px;
            object-fit: contain;
            display: block;
        }

        /* Tombol Batalkan Pesanan di Step 3 */
        .btn-cancel-checkout {
            width: 100%;
            margin-top: 10px;
            padding: 11px 20px;
            border-radius: 999px;
            background: rgba(255, 245, 245, 0.85) !important;
            border: 1.5px solid rgba(192, 57, 43, 0.45) !important;
            color: #c0392b !important;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-cancel-checkout:hover {
            background: #c0392b !important;
            color: #fff !important;
            border-color: #c0392b !important;
            transform: translateY(-1px);
        }

        /* History Card Styling */
        .history-card {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 18px;
            padding: 15px;
            margin-bottom: 12px;
            box-shadow: 0 6px 18px rgba(56, 24, 12, 0.06);
        }
        .history-items-list {
            background: rgba(250, 245, 238, 0.85);
            border-radius: 12px;
            padding: 9px 12px;
            margin: 8px 0 10px 0;
            font-size: 12.5px;
            color: #4a3529;
            line-height: 1.55;
        }
        .history-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        .btn-history-mini {
            flex: 1;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid rgba(92, 45, 28, 0.25);
            background: #fff;
            color: #5c2d1c;
            transition: all 0.2s ease;
        }
        .btn-history-mini:hover {
            background: #5c2d1c;
            color: #fff;
        }
        .btn-history-mini.primary {
            background: linear-gradient(135deg, #703520, #38180c);
            color: #fff;
            border: none;
        }

        .modal-overlay {
            position: fixed; inset: 0; background: rgba(24, 10, 4, 0.52);
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; padding: 20px; box-sizing: border-box;
            animation: fadeIn 0.2s ease;
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-box {
            background: rgba(255, 252, 248, 0.88);
            backdrop-filter: blur(26px) saturate(190%);
            -webkit-backdrop-filter: blur(26px) saturate(190%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 26px; padding: 28px 25px 25px 25px;
            max-width: 520px; width: 100%; max-height: 90vh; overflow-y: auto;
            position: relative; box-shadow: 0 24px 60px rgba(38, 16, 8, 0.28), inset 0 1px 1px rgba(255, 255, 255, 1);
            animation: slideUp 0.25s ease;
        }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-box .close-btn {
            position: absolute; top: 14px; right: 16px;
            background: rgba(255, 255, 255, 0.75); border: 1px solid rgba(92, 45, 28, 0.15);
            width: 34px; height: 34px; border-radius: 50%;
            font-size: 20px; color: #5c2d1c;
            cursor: pointer; line-height: 1; padding: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .modal-box .close-btn:hover { background: #5c2d1c; color: #fff; }

        /* Custom Liquid Glass Alert & Confirm Modal */
        .custom-dialog-overlay {
            position: fixed; inset: 0; background: rgba(20, 8, 3, 0.55);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 2500; padding: 20px;
        }
        .custom-dialog-overlay.show { display: flex; animation: fadeIn 0.18s ease; }
        .custom-dialog-card {
            background: linear-gradient(145deg, rgba(255, 253, 249, 0.94), rgba(255, 245, 232, 0.88));
            backdrop-filter: blur(28px) saturate(200%);
            -webkit-backdrop-filter: blur(28px) saturate(200%);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 26px;
            padding: 28px 24px 22px 24px;
            max-width: 390px; width: 100%;
            text-align: center;
            box-shadow: 0 24px 55px rgba(38, 16, 8, 0.3), inset 0 1px 2px rgba(255, 255, 255, 1);
            animation: slideUp 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .custom-dialog-icon { font-size: 42px; margin-bottom: 10px; display: block; }
        .custom-dialog-title { font-family: 'Playfair Display', serif; color: #261008; font-size: 20px; margin: 0 0 8px 0; }
        .custom-dialog-msg { color: #5c483d; font-size: 14px; line-height: 1.55; margin: 0 0 20px 0; }

        .card-stepper { display: flex; align-items: center; gap: 10px; }
        .card-stepper button {
            width: 32px; height: 32px; border-radius: 50%;
            border: 1px solid #5c2d1c; background: #fff; color: #5c2d1c;
            font-size: 17px; font-weight: 700; cursor: pointer;
            transition: background-color .2s, color .2s;
        }
        .card-stepper button:hover { background: #5c2d1c; color: #fff; }
        .card-stepper span { min-width: 18px; text-align: center; font-weight: 700; color: #5c2d1c; }

        .cart-item {
            background: rgba(255, 255, 255, 0.68); border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 16px; padding: 14px; margin-bottom: 12px;
        }
        .cart-item-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 10px;
        }
        .cart-item-header strong { color: #5c2d1c; font-size: 15px; }
        .cart-item-opsi {
            font-size: 12px; color: #77655a; margin: 2px 0 8px 0; line-height: 1.5;
        }
        .cart-item-opsi div { padding: 1px 0; }
        .cart-item-remove {
            background: none; border: none; color: #c0392b; cursor: pointer;
            font-size: 16px; line-height: 1; padding: 0;
        }
        .cart-item-controls {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 10px;
        }
        .cart-item-subtotal { font-weight: 700; color: #b5451b; font-size: 15px; }
        .cart-total-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 4px 0 4px; border-top: 2px dashed rgba(92, 45, 28, 0.2); margin-top: 10px;
            font-size: 17px; color: #5c2d1c; font-weight: 700;
        }
        .cart-empty { text-align: center; color: #888; padding: 40px 10px; font-size: 15px; }
        .cart-empty-icon { font-size: 55px; display: block; margin-bottom: 12px; }

        .customize-header {
            text-align: center; padding-bottom: 15px; border-bottom: 1px solid rgba(92, 45, 28, 0.12); margin-bottom: 18px;
        }
        .customize-header h3 { color: #5c2d1c; margin: 0 0 5px 0; font-size: 20px; }
        .customize-header .harga { color: #b5451b; font-weight: 700; font-size: 17px; }

        .opsi-group { margin-bottom: 20px; }
        .opsi-group-title {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 4px;
        }
        .opsi-group-title strong { color: #5c2d1c; font-size: 15px; }
        .opsi-group-title .wajib {
            background: #dcf3e3; color: #1e7e34; font-size: 10px; font-weight: 700;
            padding: 2px 8px; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .opsi-group-subtitle {
            font-size: 12px; color: #888; margin-bottom: 10px;
        }

        .opsi-option {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 6px; border-bottom: 1px dashed rgba(92, 45, 28, 0.12);
            cursor: pointer; border-radius: 10px;
        }
        .opsi-option:last-child { border-bottom: none; }
        .opsi-option label {
            display: flex; align-items: center; justify-content: space-between;
            width: 100%; cursor: pointer; font-size: 14px; color: #2b1810;
        }
        .opsi-option input[type="radio"] {
            appearance: none; -webkit-appearance: none;
            width: 22px; height: 22px; border: 2px solid #bbb; border-radius: 50%;
            cursor: pointer; position: relative; transition: all .2s;
            flex-shrink: 0;
        }
        .opsi-option input[type="radio"]:hover { border-color: #5c2d1c; }
        .opsi-option input[type="radio"]:checked {
            border-color: #27ae60; border-width: 6px;
        }
        .opsi-option:hover { background: rgba(255, 255, 255, 0.6); }

        .tambahan-harga {
            color: #27ae60; font-size: 12px; font-weight: 700; margin-left: 4px;
        }

        .qty-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 0; border-top: 1px solid rgba(92, 45, 28, 0.12); margin-top: 10px;
        }
        .qty-row label { font-weight: 700; color: #5c2d1c; font-size: 15px; }

        body.has-cart { padding-bottom: 95px; }
    </style>
</head>
<body>

    <!-- Notifikasi Glass Toast -->
    <div id="glass-toast">
        <span>✨</span>
        <span id="glass-toast-text">Ditambahkan ke keranjang</span>
    </div>

    <!-- Custom Liquid Glass Alert Modal -->
    <div id="glass-alert-overlay" class="custom-dialog-overlay">
        <div class="custom-dialog-card">
            <span class="custom-dialog-icon" id="glass-alert-icon">⚠️</span>
            <h4 class="custom-dialog-title" id="glass-alert-title">Perhatian</h4>
            <p class="custom-dialog-msg" id="glass-alert-msg">Pesan peringatan</p>
            <button type="button" class="btn-save" style="width:100%; padding:11px;" onclick="tutupGlassAlert()">Oke, Mengerti</button>
        </div>
    </div>

    <!-- Custom Liquid Glass Confirm Batalkan Pesanan Modal -->
    <div id="cancel-confirm-overlay" class="custom-dialog-overlay">
        <div class="custom-dialog-card">
            <span class="custom-dialog-icon">❌</span>
            <h4 class="custom-dialog-title">Batalkan Pesanan?</h4>
            <p class="custom-dialog-msg" id="cancel-confirm-msg">Yakin ingin membatalkan pesanan ini? Pesanan akan otomatis dibatalkan di sistem kasir.</p>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="tutupConfirmBatal(false)" style="flex:1; padding:11px; background:#fff; border:1px solid rgba(92,45,28,0.25); color:#5c2d1c; font-weight:700; cursor:pointer;">Tidak</button>
                <button type="button" id="btn-confirm-cancel-yes" onclick="tutupConfirmBatal(true)" style="flex:1; padding:11px; background:linear-gradient(135deg,#e74c3c,#c0392b); color:#fff; border:none; font-weight:700; cursor:pointer;">Ya, Batalkan</button>
            </div>
        </div>
    </div>

    <header>
        <h1>Warkop Pojok</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php" class="active">Menu</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About Us</a>
            <a href="gallery.php">Gallery</a>
        </nav>
    </header>

    <main>
        <div style="text-align: center; margin-bottom: 24px;">
            <h2 style="color: #5c2d1c; font-size: 30px; margin-bottom: 8px;">Menu Spesial Kami</h2>
            <p style="color: #5c483d; font-size: 15px;">Klik tombol <strong>+</strong> untuk menambah ke keranjang, lalu buka keranjang untuk atur pesananmu.</p>
        </div>

        <div class="menu-toolbar">
            <div class="search-track-row">
                <div class="search-glass-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="menu-search-input" placeholder="Cari kopi, mie, roti bakar, atau cemilan..." oninput="filterMenu()">
                </div>
                <button type="button" class="btn-track-order" onclick="bukaLacakPesanan()">🎫 Lacak Pesanan</button>
                <button type="button" class="btn-track-order" onclick="bukaRiwayatPesanan()">
                    🕒 Riwayat <span class="history-badge" id="history-count-badge">0</span>
                </button>
            </div>

            <?php if (!empty($kategoriList)): ?>
            <div class="category-pills" id="category-pills">
                <button type="button" class="cat-pill active" onclick="pilihKategori('all', this)">Semua Menu</button>
                <?php foreach ($kategoriList as $kat): ?>
                    <button type="button" class="cat-pill" onclick="pilihKategori('<?= htmlspecialchars(strtolower($kat), ENT_QUOTES) ?>', this)">
                        <?= htmlspecialchars($kat) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($todayPromo): ?>
        <div id="daily-promo-banner" class="promo-strip-glass">
            <div style="text-align: left; flex: 1; min-width: 240px;">
                <span class="promo-strip-badge">
                    PROMO HARI INI • -<?= htmlspecialchars((string) $todayPromo['persen']) ?>%
                </span>
                <h3 style="color: #261008; font-size: 17px; margin: 0 0 3px 0;">
                    🔥 <?= htmlspecialchars($todayPromo['judul']) ?>
                </h3>
                <p style="color: #5c483d; font-size: 13.5px; margin: 0; line-height: 1.5;">
                    <?= htmlspecialchars($todayPromo['deskripsi']) ?>
                </p>
            </div>
        </div>
        <?php endif; ?>

        <div id="menu-loader">
            <div class="utensils-icon">🍽️</div>
            <p>Sedang menyiapkan menu lezat...</p>
        </div>

        <div id="product-grid-container" class="product-grid" style="display: none;">
            <?php if (empty($daftarMenuTersedia)): ?>
                <p style="text-align:center; color:red; grid-column: 1/-1;">Belum ada menu yang tersedia.</p>
            <?php else: ?>
                <?php foreach ($daftarMenuTersedia as $item): ?>
                    <?php
                    $isPromo = $todayPromo && strcasecmp($item['nama'], $todayPromo['produk']) === 0;
                    $finalPrice = $isPromo
                        ? $item['harga'] - (($item['harga'] * $todayPromo['persen']) / 100)
                        : $item['harga'];
                    $katAttr = strtolower(trim((string) ($item['kategori'] ?? '')));
                    ?>
                    <div class="product-card menu-item-card"
                         data-nama="<?= htmlspecialchars(strtolower($item['nama'])) ?>"
                         data-deskripsi="<?= htmlspecialchars(strtolower($item['deskripsi'] ?? '')) ?>"
                         data-kategori="<?= htmlspecialchars($katAttr) ?>"
                         style="display:flex; flex-direction:column; overflow:hidden; padding:0; position:relative;">
                        <?php if ($isPromo): ?>
                            <span style="background:linear-gradient(135deg,#f39c12,#d35400); color:white; padding:5px 12px; border-radius:999px; font-size:11px; font-weight:800; position:absolute; top:12px; right:12px; box-shadow:0 4px 12px rgba(0,0,0,.22); z-index:3;">
                                PROMO -<?= htmlspecialchars((string) $todayPromo['persen']) ?>%
                            </span>
                        <?php endif; ?>

                        <div style="overflow:hidden; height:185px;">
                            <img src="<?= htmlspecialchars($item['image_url'] ?: 'https://via.placeholder.com/400x250?text=Warkop+Pojok') ?>" alt="<?= htmlspecialchars($item['nama']) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
                        </div>
                        <div style="padding: 20px; display:flex; flex-direction:column; flex:1;">
                            <h3 style="color:#261008; margin:0 0 8px 0; font-size:19px;"><?= htmlspecialchars($item['nama']) ?></h3>
                            <p style="color:#5c483d; font-size:13.5px; line-height:1.55; margin:0 0 15px 0; flex:1;"><?= htmlspecialchars($item['deskripsi'] ?: '') ?></p>
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
                                <?php if ($isPromo): ?>
                                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                        <span style="font-weight:800; color:#c04b1e; font-size:17px;"><?= formatRupiah($finalPrice) ?></span>
                                        <span style="text-decoration: line-through; color:#999; font-size:13px;"><?= formatRupiah($item['harga']) ?></span>
                                    </div>
                                <?php else: ?>
                                    <div style="font-weight:800; color:#c04b1e; font-size:17px;"><?= formatRupiah($item['harga']) ?></div>
                                <?php endif; ?>

                                <div class="card-stepper">
                                    <button type="button" onclick="klikTambah(<?= (int) $item['id'] ?>)" aria-label="Tambah <?= htmlspecialchars($item['nama']) ?>">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <p id="menu-not-found" style="display:none; text-align:center; color:#5c2d1c; font-weight:600; padding:40px 10px;">
            Menu yang kamu cari tidak ditemukan. Coba kata kunci lain ya!
        </p>
    </main>

    <div class="cart-sticky-bar" id="sticky-bar" style="display: none;">
        <div>
            <span id="sticky-jumlah" style="font-size: 13px;">0 item</span>
            <strong id="sticky-total">Rp 0</strong>
        </div>
        <button type="button" id="btn-buka-keranjang" onclick="bukaKeranjang()" disabled>🛒 Lihat Keranjang</button>
    </div>

    <!-- MODAL RIWAYAT PESANAN -->
    <div class="modal-overlay" id="history-overlay" style="display: none;">
        <div class="modal-box">
            <button type="button" class="close-btn" onclick="tutupRiwayatPesanan()" aria-label="Tutup">&times;</button>
            <div style="display:flex; justify-content:space-between; align-items:center; padding-right:34px; margin-bottom:6px;">
                <h3 style="color:#5c2d1c; margin:0; font-family:'Playfair Display',serif; font-size:22px;">🕒 Riwayat Pesanan</h3>
                <button type="button" id="btn-clear-history" onclick="hapusSemuaRiwayat()" style="background:none; border:none; color:#c0392b; font-size:12px; font-weight:700; cursor:pointer; display:none;">Hapus Semua</button>
            </div>
            <p style="color:#666; font-size:13px; margin:0 0 16px 0;">Daftar pesanan yang pernah kamu buat di perangkat ini.</p>

            <div id="history-list-container"></div>
        </div>
    </div>

    <!-- MODAL LACAK PESANAN -->
    <div class="modal-overlay" id="track-overlay" style="display: none;">
        <div class="modal-box">
            <button type="button" class="close-btn" onclick="tutupLacakPesanan()" aria-label="Tutup">&times;</button>
            <h3 style="text-align:center; color:#5c2d1c; margin:4px 0 6px 0; font-family:'Playfair Display',serif; font-size:22px;">🎫 Lacak Status Pesanan</h3>
            <p style="text-align:center; color:#666; font-size:13px; margin-bottom:18px;">Masukkan kode tiket pesanan (misal: 12) atau nama pemesan. Status otomatis diperbarui setiap 5 detik.</p>

            <div style="display:flex; gap:10px;">
                <input type="text" id="input-track-query" class="cart-item-note" placeholder="Contoh: 12 atau Budi" style="flex:1;" onkeydown="if(event.key==='Enter') cariStatusPesanan()">
                <button type="button" class="btn-save" style="padding:11px 22px;" onclick="cariStatusPesanan()">Cek</button>
            </div>

            <div id="track-result-container"></div>
        </div>
    </div>

    <!-- MODAL CUSTOMIZE -->
    <div class="modal-overlay" id="customize-overlay" style="display: none;">
        <div class="modal-box">
            <button type="button" class="close-btn" onclick="tutupCustomize()" aria-label="Tutup">&times;</button>

            <div class="customize-header">
                <h3 id="customize-nama">Nama Menu</h3>
                <p class="harga" id="customize-harga">Rp 0</p>
            </div>

            <div id="customize-opsi-container"></div>

            <div class="qty-row">
                <label>Jumlah</label>
                <div class="card-stepper">
                    <button type="button" onclick="ubahQtyCustomize(-1)">−</button>
                    <span id="customize-qty">1</span>
                    <button type="button" onclick="ubahQtyCustomize(1)">+</button>
                </div>
            </div>

            <button type="button" class="btn-save" style="width:100%; margin-top:15px;" id="btn-add-to-cart" onclick="addToCartFromCustomize()">
                Add to cart - Rp 0
            </button>
        </div>
    </div>

    <!-- MODAL KERANJANG -->
    <div class="modal-overlay" id="cart-overlay" style="display: none;">
        <div class="modal-box">
            <button type="button" class="close-btn" onclick="tutupKeranjang()" aria-label="Tutup">&times;</button>
            <h3 style="color:#5c2d1c; margin: 5px 0 18px 0;">🛒 Keranjang Kamu</h3>
            <div id="cart-items-list"></div>
            <div id="cart-empty-msg" class="cart-empty" style="display: none;">
                <span class="cart-empty-icon">🛒</span>
                Keranjang kamu masih kosong.
            </div>
            <div class="cart-total-row" id="cart-total-row" style="display:none;">
                <span>Total</span>
                <span id="cart-total">Rp 0</span>
            </div>
            <button type="button" class="btn-save" id="btn-lanjut-pesan" style="width:100%; margin-top:20px;" onclick="lanjutDariKeranjang()" disabled>Lanjut Pesan</button>
        </div>
    </div>

    <!-- MODAL CHECKOUT -->
    <div class="modal-overlay" id="checkout-overlay" style="display: none;">
        <div class="modal-box">
            <button type="button" class="close-btn" onclick="tutupCheckout()" aria-label="Tutup">&times;</button>

            <div class="order-progress">
                <span id="progress-1" class="active">1. Info Nama</span>
                <span id="progress-2">2. Konfirmasi</span>
                <span id="progress-3">3. Bayar</span>
            </div>

            <!-- STEP 1: INFO NAMA -->
            <div class="order-step active" id="step-1">
                <h3 style="text-align:center; color:#5c2d1c; margin-top:5px;">Info Nama</h3>
                <p style="text-align:center; color:#888; font-size:13px; margin-bottom:22px;">Isi nama kamu biar pesananmu gampang dicari.</p>
                <div class="order-field-box">
                    <label for="input-nama">Nama Kamu</label>
                    <input type="text" id="input-nama" placeholder="Contoh: Budi">
                </div>
                <div style="text-align: center; margin-top: 10px;">
                    <button type="button" class="btn-save" onclick="lanjutKeRingkasan()">Lanjut</button>
                </div>
            </div>

            <!-- STEP 2: KONFIRMASI & PILIH METODE BAYAR -->
            <div class="order-step" id="step-2">
                <h3 style="text-align:center; color:#5c2d1c; margin-top:5px;">Konfirmasi Pesanan</h3>
                <p style="text-align:center; color:#888; font-size:13px; margin-bottom:18px;">
                    Atas nama <strong id="confirm-nama" style="color:#5c2d1c;">-</strong>
                </p>
                <div id="ringkasan-pesanan"></div>

                <!-- Pilihan Metode Pembayaran -->
                <div class="payment-method-section">
                    <span class="payment-method-label">💳 Pilih Metode Pembayaran:</span>
                    <div class="payment-method-grid">
                        <div class="payment-method-card selected" id="pm-card-qris" onclick="pilihMetodeBayar('qris')">
                            <span class="pm-check">✓</span>
                            <span class="pm-icon">📲</span>
                            <span class="pm-title">QRIS</span>
                            <span class="pm-sub">GoPay, OVO, DANA, M-Banking</span>
                        </div>
                        <div class="payment-method-card" id="pm-card-kasir" onclick="pilihMetodeBayar('kasir')">
                            <span class="pm-check">✓</span>
                            <span class="pm-icon">💵</span>
                            <span class="pm-title">Bayar di Kasir</span>
                            <span class="pm-sub">Tunai langsung di meja kasir</span>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="button" onclick="gantiStep(1)" style="flex:1; background:#fff; border:1px solid #5c2d1c; color:#5c2d1c; font-weight:700; padding:12px; cursor:pointer;">Kembali</button>
                    <button type="button" class="btn-save" style="flex:1.4; padding:12px;" onclick="prosesPembayaran()">Buat Pesanan &amp; Bayar</button>
                </div>
            </div>

            <!-- STEP 3: BAYAR (QRIS ATAU KASIR) -->
            <div class="order-step" id="step-3">
                <div style="text-align: center; margin-bottom: 12px;">
                    <p style="font-weight: 800; color: #5c2d1c; margin: 0 0 3px 0; font-size: 19px;">Pesanan Berhasil Dibuat!</p>
                    <p id="step3-subtitle" style="font-size: 12.5px; color: #77655a; margin: 0;">Scan QRIS di bawah untuk melakukan pembayaran</p>
                </div>

                <!-- KOTAK PEMBAYARAN QRIS (Muncul jika metode = QRIS) -->
                <div class="qris-box-glass" id="qris-container-step3">
                    <span class="qris-header-tag">📲 SCAN QRIS PEMBAYARAN</span>
                    <div>
                        <div class="qris-img-frame">
                            <img id="qris-img" src="" alt="QRIS Pembayaran Warkop Pojok">
                        </div>
                    </div>
                    <p style="margin: 10px 0 2px 0; font-size: 13px; color: #5c483d;">
                        Total Bayar: <strong id="total-bayar-qris" style="color: #b5451b; font-size: 17px;">Rp 0</strong>
                    </p>
                    <p style="margin: 0; font-size: 11px; color: #888;">
                        Mendukung GoPay, OVO, DANA, ShopeePay &amp; Mobile Banking
                    </p>
                </div>

                <!-- KODE PESANAN -->
                <div style="text-align: center; padding: 14px; background: linear-gradient(135deg, rgba(255,248,230,0.85), rgba(255,233,199,0.9)); border-radius: 16px; border: 2px dashed #e67e22; margin-bottom: 12px;">
                    <p style="font-size: 11px; color: #888; margin: 0 0 2px 0; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 600;">Kode Pesanan</p>
                    <p style="font-size: 36px; font-weight: 900; color: #b5451b; margin: 0 0 8px 0; letter-spacing: 2px;" id="kode-pesanan">#0</p>
                    <button type="button" onclick="salinKodePesanan()" style="background: rgba(255,255,255,0.85); border: 1px solid rgba(181,69,27,0.35); color: #5c2d1c; font-size: 12px; font-weight: 700; padding: 5px 15px; border-radius: 999px; cursor: pointer;">
                        📋 Salin Kode
                    </button>
                </div>

                <!-- INSTRUKSI LANGKAH SELANJUTNYA (Berubah otomatis sesuai QRIS / Kasir) -->
                <div style="background: rgba(255,243,205,0.8); border-left: 4px solid #e67e22; padding: 12px 14px; border-radius: 12px; margin-bottom: 12px;">
                    <p style="font-size: 13px; font-weight: 700; color: #b5451b; margin: 0 0 6px 0;">⚠️ Langkah selanjutnya:</p>
                    <ol id="step3-instructions" style="margin: 0; padding-left: 18px; font-size: 12.5px; color: #555; line-height: 1.65;">
                        <li>Scan <strong>QRIS</strong> di atas sesuai total nominal</li>
                        <li>Tunjukkan bukti bayar &amp; sebutkan kode <strong id="kode-pesanan-inline">#0</strong> ke kasir</li>
                        <li>Kasir konfirmasi → pesananmu <strong>langsung diproses</strong></li>
                    </ol>
                </div>

                <div style="text-align: center; padding: 9px; background: rgba(238,246,255,0.85); border-radius: 12px; margin-bottom: 12px; border: 1px solid #cfe2f3;">
                    <p style="font-size: 12.5px; color: #333; margin: 0; font-weight: 600;">
                        ⏱️ Bayar dalam: <span id="timer-expired" style="color: #2c7be5; font-size: 15px; font-weight: 700; font-family: monospace;">15:00</span>
                    </p>
                    <p style="font-size: 11px; color: #888; margin: 2px 0 0 0;">Lewat dari waktu ini, pesanan otomatis dibatalkan</p>
                </div>

                <p id="status-pesan" style="text-align: center; font-size: 13px; font-weight: 600; display: none; margin-top: 10px;"></p>

                <button type="button" class="btn-save" style="width:100%;" onclick="selesaiPesan()">✓ Selesai &amp; Simpan Riwayat</button>
                <button type="button" id="btn-cancel-order-step3" class="btn-cancel-checkout" onclick="batalkanPesananSaatBayar()">❌ Batalkan Pesanan</button>
            </div>
        </div>
    </div>

    <button type="button" id="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">↑</button>

    <footer>
        <p>Jl.KH Ilyas RT 017/007 No.02, RT.16/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12940 | WhatsApp: 0813-9859-0142</p>
        <p>&copy; 2026 Warkop Pojok. All Rights Reserved.</p>
    </footer>

    <script>
        const STORAGE_KEY_CART = 'warkop_pojok_cart_v1';
        const STORAGE_KEY_LAST_ORDER = 'warkop_pojok_last_order_v1';
        const STORAGE_KEY_HISTORY = 'warkop_pojok_history_v1';

        const daftarMenuTersedia = <?= json_encode($daftarMenuTersedia, JSON_UNESCAPED_UNICODE) ?>;
        const keranjang = {};
        let cartCounter = 0;
        let currentOrderId = null;
        let metodeBayarDipilih = 'qris'; // 'qris' atau 'kasir'
        let cancelConfirmResolver = null;
        let timerInterval = null;
        let toastTimeout = null;
        let trackPollInterval = null;
        let kategoriAktif = 'all';

        let customizeState = {
            produk: null,
            pilihan: {},
            jumlah: 1,
            opsiList: []
        };

        const formatIDR = (num) =>
            new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);

        /* ================= PILIH METODE PEMBAYARAN ================= */
        function pilihMetodeBayar(metode) {
            metodeBayarDipilih = metode;
            document.getElementById('pm-card-qris').classList.toggle('selected', metode === 'qris');
            document.getElementById('pm-card-kasir').classList.toggle('selected', metode === 'kasir');
        }

        /* ================= CUSTOM LIQUID GLASS ALERT & CONFIRM ================= */
        function tampilkanGlassAlert(pesan, judul = 'Perhatian', ikon = '⚠️') {
            document.getElementById('glass-alert-icon').textContent = ikon;
            document.getElementById('glass-alert-title').textContent = judul;
            document.getElementById('glass-alert-msg').textContent = pesan;
            document.getElementById('glass-alert-overlay').classList.add('show');
        }

        function tutupGlassAlert() {
            document.getElementById('glass-alert-overlay').classList.remove('show');
        }

        function bukaConfirmBatal(orderId) {
            return new Promise((resolve) => {
                cancelConfirmResolver = resolve;
                document.getElementById('cancel-confirm-msg').textContent =
                    `Yakin ingin membatalkan pesanan #${orderId}? Pesanan akan langsung dibatalkan dan tidak diproses kasir.`;
                document.getElementById('cancel-confirm-overlay').classList.add('show');
            });
        }

        function tutupConfirmBatal(hasil) {
            document.getElementById('cancel-confirm-overlay').classList.remove('show');
            if (cancelConfirmResolver) {
                cancelConfirmResolver(hasil);
                cancelConfirmResolver = null;
            }
        }

        /* ================= RIWAYAT PESANAN (LOCALSTORAGE) ================= */
        function getRiwayatPesanan() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY_HISTORY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        function simpanKeRiwayatPesanan(orderObj) {
            try {
                const list = getRiwayatPesanan();
                const exists = list.some((item) => Number(item.id) === Number(orderObj.id));
                if (!exists) {
                    list.unshift(orderObj);
                    localStorage.setItem(STORAGE_KEY_HISTORY, JSON.stringify(list.slice(0, 30)));
                }
                perbaruiBadgeRiwayat();
            } catch (e) {}
        }

        function tandaiRiwayatDibatalkan(orderId) {
            try {
                const list = getRiwayatPesanan();
                const updated = list.map((item) => {
                    if (Number(item.id) === Number(orderId)) {
                        return { ...item, dibatalkan: true };
                    }
                    return item;
                });
                localStorage.setItem(STORAGE_KEY_HISTORY, JSON.stringify(updated));
            } catch (e) {}
        }

        function perbaruiBadgeRiwayat() {
            const badge = document.getElementById('history-count-badge');
            if (!badge) return;
            badge.textContent = getRiwayatPesanan().length;
        }

        function bukaRiwayatPesanan() {
            renderRiwayatPesanan();
            document.getElementById('history-overlay').style.display = 'flex';
        }

        function tutupRiwayatPesanan() {
            document.getElementById('history-overlay').style.display = 'none';
        }

        function hapusSemuaRiwayat() {
            localStorage.removeItem(STORAGE_KEY_HISTORY);
            perbaruiBadgeRiwayat();
            renderRiwayatPesanan();
            tampilkanToast('🗑️ Riwayat pesanan dibersihkan');
        }

        function lacakDariRiwayat(orderId) {
            tutupRiwayatPesanan();
            document.getElementById('input-track-query').value = String(orderId);
            bukaLacakPesanan();
        }

        function pesanLagiDariRiwayat(index) {
            const list = getRiwayatPesanan();
            const order = list[index];
            if (!order || !Array.isArray(order.raw_items)) {
                tampilkanToast('⚠️ Detail menu tidak tersedia');
                return;
            }

            let ditambahkan = 0;
            order.raw_items.forEach((saved) => {
                const produk = daftarMenuTersedia.find((p) => Number(p.id) === Number(saved.produk_id));
                if (produk) {
                    tambahKeKeranjang(produk, saved.pilihanOpsi || {}, Number(saved.jumlah) || 1);
                    ditambahkan++;
                }
            });

            tutupRiwayatPesanan();
            if (ditambahkan > 0) {
                tampilkanToast(`🛒 ${ditambahkan} menu dari pesanan #${order.id} masuk keranjang!`);
                bukaKeranjang();
            } else {
                tampilkanGlassAlert('Menu pada pesanan lama tersebut saat ini sudah tidak tersedia.', 'Menu Tidak Tersedia', '🍽️');
            }
        }

        function renderRiwayatPesanan() {
            const list = getRiwayatPesanan();
            const container = document.getElementById('history-list-container');
            const btnClear = document.getElementById('btn-clear-history');

            if (list.length === 0) {
                if (btnClear) btnClear.style.display = 'none';
                container.innerHTML = `
                    <div style="text-align:center; padding:36px 12px; color:#888;">
                        <div style="font-size:48px; margin-bottom:10px;">🧾</div>
                        <p style="margin:0; font-size:14px;">Belum ada riwayat pesanan tersimpan.</p>
                    </div>
                `;
                return;
            }

            if (btnClear) btnClear.style.display = 'inline-block';

            container.innerHTML = list.map((order, idx) => {
                const itemsHtml = Array.isArray(order.items)
                    ? order.items.map((it) => `
                        <div style="display:flex; justify-content:space-between;">
                            <span>• ${it.nama} x${it.jumlah}</span>
                            <strong>${formatIDR(it.harga * it.jumlah)}</strong>
                        </div>
                    `).join('')
                    : '';

                const statusBadge = order.dibatalkan
                    ? `<span style="background:#fde2e1; color:#c0392b; font-size:11px; font-weight:700; padding:2px 8px; border-radius:999px; margin-left:6px;">Dibatalkan</span>`
                    : '';

                const metodeLabel = order.metode_bayar === 'kasir' ? '💵 Bayar di Kasir' : '📲 QRIS';

                return `
                    <div class="history-card" style="${order.dibatalkan ? 'opacity:0.75;' : ''}">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <strong style="color:#5c2d1c; font-size:16px;">#${order.id} — ${order.nama_pelanggan}</strong>
                                ${statusBadge}
                            </div>
                            <strong style="color:#b5451b; font-size:15px;">${formatIDR(order.total_harga)}</strong>
                        </div>
                        <div style="font-size:11.5px; color:#888; margin-top:3px;">
                            📅 ${order.waktu} • ${metodeLabel}
                        </div>
                        <div class="history-items-list">
                            ${itemsHtml}
                        </div>
                        <div class="history-actions">
                            <button type="button" class="btn-history-mini" onclick="lacakDariRiwayat(${order.id})">🔍 Cek Status</button>
                            <button type="button" class="btn-history-mini primary" onclick="pesanLagiDariRiwayat(${idx})">🔄 Pesan Lagi</button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        /* ================= LOCALSTORAGE KERANJANG ================= */
        function simpanKeranjangKeStorage() {
            try {
                localStorage.setItem(STORAGE_KEY_CART, JSON.stringify({
                    counter: cartCounter,
                    items: keranjang
                }));
            } catch (e) {}
        }

        function muatKeranjangDariStorage() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY_CART);
                if (!raw) return;
                const parsed = JSON.parse(raw);
                if (parsed && parsed.items && typeof parsed.items === 'object') {
                    cartCounter = Number(parsed.counter) || 0;
                    Object.entries(parsed.items).forEach(([k, v]) => {
                        if (v && v.produk && v.jumlah > 0) {
                            keranjang[k] = v;
                        }
                    });
                    perbaruiStickyBar();
                }
            } catch (e) {}
        }

        window.addEventListener('DOMContentLoaded', () => {
            muatKeranjangDariStorage();
            perbaruiBadgeRiwayat();
            setTimeout(() => {
                const loader = document.getElementById('menu-loader');
                const grid = document.getElementById('product-grid-container');
                if (loader) loader.style.display = 'none';
                if (grid) grid.style.display = 'grid';
            }, 1500);
        });

        function tampilkanToast(pesan) {
            const toast = document.getElementById('glass-toast');
            const textEl = document.getElementById('glass-toast-text');
            if (!toast || !textEl) return;

            textEl.textContent = pesan;
            toast.classList.add('show');

            if (toastTimeout) clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 2200);
        }

        function pilihKategori(kat, btnEl) {
            kategoriAktif = kat;
            document.querySelectorAll('.cat-pill').forEach((b) => b.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
            filterMenu();
        }

        function filterMenu() {
            const keyword = (document.getElementById('menu-search-input')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.menu-item-card');
            let tampilCount = 0;

            cards.forEach((card) => {
                const nama = card.dataset.nama || '';
                const desk = card.dataset.deskripsi || '';
                const kat = card.dataset.kategori || '';

                const cocokKategori = kategoriAktif === 'all' || kat === kategoriAktif;
                const cocokKeyword = !keyword || nama.includes(keyword) || desk.includes(keyword);

                if (cocokKategori && cocokKeyword) {
                    card.style.display = 'flex';
                    tampilCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const notFound = document.getElementById('menu-not-found');
            if (notFound) {
                notFound.style.display = (cards.length > 0 && tampilCount === 0) ? 'block' : 'none';
            }
        }

        function bukaLacakPesanan() {
            const inputEl = document.getElementById('input-track-query');
            const savedOrder = localStorage.getItem(STORAGE_KEY_LAST_ORDER);
            if (!inputEl.value.trim() && savedOrder) {
                inputEl.value = savedOrder;
            }
            document.getElementById('track-overlay').style.display = 'flex';
            inputEl.focus();
            if (inputEl.value.trim()) {
                cariStatusPesanan();
            }
            mulaiAutoRefreshTrack();
        }

        function tutupLacakPesanan() {
            document.getElementById('track-overlay').style.display = 'none';
            if (trackPollInterval) {
                clearInterval(trackPollInterval);
                trackPollInterval = null;
            }
        }

        function mulaiAutoRefreshTrack() {
            if (trackPollInterval) clearInterval(trackPollInterval);
            trackPollInterval = setInterval(() => {
                const isOpen = document.getElementById('track-overlay').style.display === 'flex';
                const hasQuery = document.getElementById('input-track-query').value.trim() !== '';
                if (isOpen && hasQuery) {
                    cariStatusPesanan(true);
                }
            }, 5000);
        }

        async function cariStatusPesanan(silent = false) {
            const raw = document.getElementById('input-track-query').value.trim().replace(/^#/, '');
            const container = document.getElementById('track-result-container');
            if (!raw) {
                if (!silent) {
                    container.innerHTML = `<p style="color:#c0392b; font-size:13px; text-align:center; margin-top:14px;">Isi kode pesanan atau nama kamu dulu ya.</p>`;
                }
                return;
            }

            if (!silent) {
                container.innerHTML = `<p style="color:#5c2d1c; font-size:13px; text-align:center; margin-top:14px;">Mencari pesanan...</p>`;
            }

            try {
                const res = await fetch('order-service.php');
                const json = await res.json();
                const orders = Array.isArray(json) ? json : (json.data || []);

                const hasil = orders.filter((o) => {
                    const idMatch = String(o.id) === raw;
                    const namaMatch = (o.nama_pelanggan || '').toLowerCase().includes(raw.toLowerCase());
                    return idMatch || namaMatch;
                }).slice(0, 5);

                if (hasil.length === 0) {
                    container.innerHTML = `<p style="color:#c0392b; font-size:13px; text-align:center; margin-top:14px;">Pesanan dengan kode/nama "<strong>${raw}</strong>" tidak ditemukan.</p>`;
                    return;
                }

                const waktuUpdate = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                container.innerHTML = hasil.map((o) => {
                    const bayar = (o.status_pembayaran || 'menunggu').toLowerCase();
                    const dapur = (o.status_pesanan || 'baru').toLowerCase();

                    const badgeBayar = bayar === 'lunas'
                        ? `<span class="status-pill status-lunas">✓ Lunas</span>`
                        : (bayar === 'gagal' || bayar === 'expired'
                            ? `<span class="status-pill status-gagal">✕ Dibatalkan</span>`
                            : `<span class="status-pill status-menunggu">⏳ Menunggu Konfirmasi Kasir</span>`);

                    const badgeDapur = dapur === 'selesai'
                        ? `<span class="status-pill status-selesai">🎉 Siap Diambil / Selesai</span>`
                        : (dapur === 'diproses'
                            ? `<span class="status-pill status-diproses">🍳 Sedang Dibuat</span>`
                            : `<span class="status-pill status-baru">📋 Antrean Baru</span>`);

                    return `
                        <div class="track-result-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                <strong style="color:#5c2d1c; font-size:16px;">#${o.id} — ${o.nama_pelanggan || 'Pelanggan'}</strong>
                                <strong style="color:#c04b1e; font-size:14px;">${formatIDR(o.total_harga || 0)}</strong>
                            </div>
                            <div>${badgeBayar} ${badgeDapur}</div>
                        </div>
                    `;
                }).join('') + `<p style="text-align:center; font-size:11px; color:#888; margin:10px 0 0 0;">🔄 Diperbarui otomatis pukul ${waktuUpdate}</p>`;
            } catch (e) {
                if (!silent) {
                    container.innerHTML = `<p style="color:#c0392b; font-size:13px; text-align:center; margin-top:14px;">Gagal memuat status pesanan.</p>`;
                }
            }
        }

        function normalizePilihan(p) {
            if (typeof p === 'string') return { label: p, tambahan: 0 };
            if (p && typeof p === 'object') {
                return { label: p.label || String(p), tambahan: Number(p.tambahan) || 0 };
            }
            return { label: String(p), tambahan: 0 };
        }

        function hitungTambahan(pilihanOpsi) {
            let t = 0;
            Object.values(pilihanOpsi || {}).forEach((v) => {
                t += normalizePilihan(v).tambahan;
            });
            return t;
        }

        function klikTambah(idProduk) {
            const produk = daftarMenuTersedia.find((p) => Number(p.id) === Number(idProduk));
            if (!produk) return;

            let opsiList = [];
            try {
                opsiList = typeof produk.opsi === 'string' ? JSON.parse(produk.opsi) : (produk.opsi || []);
            } catch (e) {
                opsiList = [];
            }

            if (opsiList.length === 0) {
                tambahKeKeranjang(produk, {}, 1);
                tampilkanToast(`✓ ${produk.nama} masuk keranjang`);
                return;
            }

            bukaCustomize(produk, opsiList);
        }

        function bukaCustomize(produk, opsiList) {
            customizeState = {
                produk: produk,
                pilihan: {},
                jumlah: 1,
                opsiList: opsiList
            };

            document.getElementById('customize-nama').textContent = produk.nama;
            document.getElementById('customize-harga').textContent = formatIDR(produk.harga);
            document.getElementById('customize-qty').textContent = '1';

            const container = document.getElementById('customize-opsi-container');
            container.innerHTML = opsiList.map((grup, idxGrup) => {
                const optionsHTML = grup.pilihan.map((pilihan) => {
                    const norm = normalizePilihan(pilihan);
                    const hargaLabel = norm.tambahan > 0
                        ? `<span class="tambahan-harga">(+${formatIDR(norm.tambahan)})</span>`
                        : '';
                    const safeLabel = norm.label.replace(/'/g, "\\'");

                    return `
                        <div class="opsi-option">
                            <label>
                                <span>${norm.label} ${hargaLabel}</span>
                                <input type="radio" name="opsi_${idxGrup}" value="${norm.label}"
                                    onchange="pilihOpsi('${grup.nama}', '${safeLabel}', ${norm.tambahan})">
                            </label>
                        </div>
                    `;
                }).join('');

                return `
                    <div class="opsi-group">
                        <div class="opsi-group-title">
                            <strong>${grup.nama}</strong>
                            ${grup.wajib ? '<span class="wajib">Wajib</span>' : '<span class="wajib" style="background:#f0f0f0;color:#888;">Opsional</span>'}
                        </div>
                        <div class="opsi-group-subtitle">Pilih 1</div>
                        ${optionsHTML}
                    </div>
                `;
            }).join('');

            updateTombolAddToCart();
            document.getElementById('customize-overlay').style.display = 'flex';
        }

        function pilihOpsi(namaGrup, label, tambahan) {
            customizeState.pilihan[namaGrup] = { label: label, tambahan: tambahan };
            updateTombolAddToCart();
        }

        function ubahQtyCustomize(delta) {
            customizeState.jumlah = Math.max(1, customizeState.jumlah + delta);
            document.getElementById('customize-qty').textContent = customizeState.jumlah;
            updateTombolAddToCart();
        }

        function updateTombolAddToCart() {
            const tambahan = hitungTambahan(customizeState.pilihan);
            const total = (Number(customizeState.produk.harga) + tambahan) * customizeState.jumlah;
            document.getElementById('btn-add-to-cart').textContent = `Add to cart - ${formatIDR(total)}`;
        }

        function addToCartFromCustomize() {
            const opsiList = customizeState.opsiList || [];
            for (const grup of opsiList) {
                if (grup.wajib && !customizeState.pilihan[grup.nama]) {
                    tampilkanGlassAlert(`Silakan pilih "${grup.nama}" terlebih dahulu sebelum menambahkan ke keranjang.`, 'Pilihan Belum Lengkap', '☕');
                    return;
                }
            }

            const namaProduk = customizeState.produk.nama;
            tambahKeKeranjang(customizeState.produk, customizeState.pilihan, customizeState.jumlah);
            tutupCustomize();
            tampilkanToast(`✓ ${namaProduk} masuk keranjang`);
        }

        function tutupCustomize() {
            document.getElementById('customize-overlay').style.display = 'none';
            customizeState = { produk: null, pilihan: {}, jumlah: 1, opsiList: [] };
        }

        function tambahKeKeranjang(produk, pilihanOpsi, jumlah) {
            const opsiStr = JSON.stringify(pilihanOpsi);

            let existingKey = null;
            for (const key of Object.keys(keranjang)) {
                if (Number(keranjang[key].produk.id) === Number(produk.id) &&
                    JSON.stringify(keranjang[key].pilihanOpsi) === opsiStr) {
                    existingKey = key;
                    break;
                }
            }

            if (existingKey) {
                keranjang[existingKey].jumlah += jumlah;
            } else {
                cartCounter++;
                const newKey = 'cart_' + cartCounter;
                keranjang[newKey] = {
                    produk: produk,
                    jumlah: jumlah,
                    catatan: '',
                    pilihanOpsi: pilihanOpsi
                };
            }

            simpanKeranjangKeStorage();
            perbaruiStickyBar();
            if (document.getElementById('cart-overlay').style.display === 'flex') {
                renderKeranjang();
            }
        }

        function ubahJumlah(cartKey, delta) {
            if (!keranjang[cartKey]) return;
            const baru = Math.max(0, keranjang[cartKey].jumlah + delta);
            if (baru === 0) {
                delete keranjang[cartKey];
            } else {
                keranjang[cartKey].jumlah = baru;
            }
            simpanKeranjangKeStorage();
            perbaruiStickyBar();
            renderKeranjang();
        }

        function ubahCatatan(cartKey, value) {
            if (keranjang[cartKey]) {
                keranjang[cartKey].catatan = value;
                simpanKeranjangKeStorage();
            }
        }

        function hapusItem(cartKey) {
            delete keranjang[cartKey];
            simpanKeranjangKeStorage();
            perbaruiStickyBar();
            renderKeranjang();
        }

        function hitungTotalKeranjang() {
            let total = 0, jumlahItem = 0;
            Object.values(keranjang).forEach((e) => {
                const tambahan = hitungTambahan(e.pilihanOpsi);
                total += (Number(e.produk.harga) + tambahan) * e.jumlah;
                jumlahItem += e.jumlah;
            });
            return { total, jumlahItem };
        }

        function perbaruiStickyBar() {
            const { total, jumlahItem } = hitungTotalKeranjang();
            const bar = document.getElementById('sticky-bar');
            document.getElementById('sticky-jumlah').textContent = jumlahItem + ' item';
            document.getElementById('sticky-total').textContent = formatIDR(total);
            document.getElementById('btn-buka-keranjang').disabled = jumlahItem === 0;

            if (jumlahItem > 0) {
                bar.style.display = 'flex';
                document.body.classList.add('has-cart');
            } else {
                bar.style.display = 'none';
                document.body.classList.remove('has-cart');
            }
        }

        function bukaKeranjang() {
            if (Object.keys(keranjang).length === 0) {
                tampilkanGlassAlert('Keranjang kamu masih kosong. Pilih menu favoritmu dulu ya!', 'Keranjang Kosong', '🛒');
                return;
            }
            document.getElementById('cart-overlay').style.display = 'flex';
            document.getElementById('sticky-bar').style.display = 'none';
            renderKeranjang();
        }

        function tutupKeranjang() {
            document.getElementById('cart-overlay').style.display = 'none';
            perbaruiStickyBar();
        }

        function renderKeranjang() {
            const list = document.getElementById('cart-items-list');
            const emptyMsg = document.getElementById('cart-empty-msg');
            const totalRow = document.getElementById('cart-total-row');
            const btnLanjut = document.getElementById('btn-lanjut-pesan');
            const entries = Object.entries(keranjang);

            if (entries.length === 0) {
                list.innerHTML = '';
                emptyMsg.style.display = 'block';
                totalRow.style.display = 'none';
                btnLanjut.disabled = true;
                document.getElementById('cart-total').textContent = 'Rp 0';
                return;
            }

            emptyMsg.style.display = 'none';
            totalRow.style.display = 'flex';
            btnLanjut.disabled = false;

            list.innerHTML = entries.map(([cartKey, e]) => {
                const tambahan = hitungTambahan(e.pilihanOpsi);
                const subtotal = (Number(e.produk.harga) + tambahan) * e.jumlah;

                let opsiHtml = '';
                const opsiEntries = Object.entries(e.pilihanOpsi || {});
                if (opsiEntries.length > 0) {
                    opsiHtml = `<div class="cart-item-opsi">${
                        opsiEntries.map(([grup, val]) => {
                            const norm = normalizePilihan(val);
                            const hrg = norm.tambahan > 0 ? ` <span style="color:#27ae60;">(+${formatIDR(norm.tambahan)})</span>` : '';
                            return `<div>• ${norm.label}${hrg}</div>`;
                        }).join('')
                    }</div>`;
                }

                return `
                    <div class="cart-item">
                        <div class="cart-item-header">
                            <strong>${e.produk.nama}</strong>
                            <button type="button" class="cart-item-remove" onclick="hapusItem('${cartKey}')" title="Hapus">🗑️</button>
                        </div>
                        ${opsiHtml}
                        <div class="cart-item-controls">
                            <div class="card-stepper">
                                <button type="button" onclick="ubahJumlah('${cartKey}', -1)">−</button>
                                <span>${e.jumlah}</span>
                                <button type="button" onclick="ubahJumlah('${cartKey}', 1)">+</button>
                            </div>
                            <span class="cart-item-subtotal">${formatIDR(subtotal)}</span>
                        </div>
                        <input type="text" class="cart-item-note"
                            placeholder="Catatan tambahan (opsional)"
                            value="${e.catatan || ''}"
                            oninput="ubahCatatan('${cartKey}', this.value)">
                    </div>
                `;
            }).join('');

            const { total } = hitungTotalKeranjang();
            document.getElementById('cart-total').textContent = formatIDR(total);
        }

        function lanjutDariKeranjang() {
            if (Object.keys(keranjang).length === 0) {
                tampilkanGlassAlert('Keranjang kamu masih kosong.', 'Keranjang Kosong', '🛒');
                return;
            }
            document.getElementById('cart-overlay').style.display = 'none';
            document.getElementById('checkout-overlay').style.display = 'flex';
            gantiStep(1);
        }

        function tutupCheckout() {
            document.getElementById('checkout-overlay').style.display = 'none';
            document.getElementById('status-pesan').style.display = 'none';
            perbaruiStickyBar();
        }

        function gantiStep(nomor) {
            [1, 2, 3].forEach((n) => {
                document.getElementById('step-' + n).classList.toggle('active', n === nomor);
                document.getElementById('progress-' + n).classList.toggle('active', n === nomor);
            });
        }

        function lanjutKeRingkasan() {
            const nama = document.getElementById('input-nama').value.trim();
            if (!nama) {
                tampilkanGlassAlert('Nama pemesan wajib diisi agar pesananmu mudah dipanggil oleh kasir.', 'Nama Wajib Diisi', '✍️');
                return;
            }

            document.getElementById('confirm-nama').textContent = nama;

            const { total } = hitungTotalKeranjang();
            let html = Object.values(keranjang).map((e) => {
                const tambahan = hitungTambahan(e.pilihanOpsi);
                const subtotal = (Number(e.produk.harga) + tambahan) * e.jumlah;

                const opsiEntries = Object.entries(e.pilihanOpsi || {});
                const opsiLine = opsiEntries.length > 0
                    ? `<div style="font-size:12px; color:#888; margin-left:8px; margin-top:-4px;">↳ ${opsiEntries.map(([g, v]) => normalizePilihan(v).label).join(', ')}</div>`
                    : '';
                const noteLine = e.catatan
                    ? `<div style="font-size:12px; color:#888; margin-left:8px; margin-top:-4px;">📝 ${e.catatan}</div>`
                    : '';

                return `
                    <div>
                        <div class="order-summary-row">
                            <span>${e.produk.nama} x${e.jumlah}</span>
                            <span>${formatIDR(subtotal)}</span>
                        </div>
                        ${opsiLine}
                        ${noteLine}
                    </div>
                `;
            }).join('');

            html += `
                <div class="order-summary-total">
                    <span>Total</span>
                    <span>${formatIDR(total)}</span>
                </div>`;

            document.getElementById('ringkasan-pesanan').innerHTML = html;
            gantiStep(2);
        }

        async function prosesPembayaran() {
            const namaPelanggan = document.getElementById('input-nama').value.trim();
            const { total } = hitungTotalKeranjang();
            const status = document.getElementById('status-pesan');
            const tombolBayar = document.querySelector('#step-2 .btn-save');

            status.style.display = 'none';
            status.textContent = '';
            tombolBayar.disabled = true;
            tombolBayar.textContent = 'Memproses...';

            const rawItemsSnapshot = [];
            const items = Object.values(keranjang).map((e) => {
                const opsiEntries = Object.entries(e.pilihanOpsi || {});
                const opsiStr = opsiEntries.map(([g, v]) => normalizePilihan(v).label).join(', ');
                const namaLengkap = opsiStr ? `${e.produk.nama} (${opsiStr})` : e.produk.nama;

                const tambahan = hitungTambahan(e.pilihanOpsi);
                const hargaFinal = Number(e.produk.harga) + tambahan;

                rawItemsSnapshot.push({
                    produk_id: e.produk.id,
                    pilihanOpsi: e.pilihanOpsi || {},
                    jumlah: e.jumlah
                });

                return {
                    nama: namaLengkap,
                    harga: hargaFinal,
                    jumlah: e.jumlah,
                    catatan: e.catatan || ''
                };
            });

            try {
                const response = await fetch('order-service.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        nama_pelanggan: namaPelanggan,
                        items: items,
                        total_harga: total
                    })
                });
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal mengirim pesanan');
                }

                currentOrderId = result.order_id;
                const formattedTotal = formatIDR(total);

                // Tampilkan Kode Pesanan
                document.getElementById('kode-pesanan').textContent = '#' + result.order_id;

                // Atur tampilan Step 3 sesuai metode pembayaran (QRIS vs Bayar di Kasir)
                const qrisBox = document.getElementById('qris-container-step3');
                const step3Sub = document.getElementById('step3-subtitle');
                const step3Inst = document.getElementById('step3-instructions');

                if (metodeBayarDipilih === 'qris') {
                    qrisBox.style.display = 'block';
                    document.getElementById('total-bayar-qris').textContent = formattedTotal;

                    const qrisData = `00020101021226580016ID.CO.WARKOPPOJOK.WWW0118936000000000000001520458125303360540${total}5802ID5912WARKOP POJOK6015JAKARTA SELATAN62120108ORDER-${result.order_id}6304`;
                    document.getElementById('qris-img').src =
                        `https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=6&data=${encodeURIComponent(qrisData)}`;

                    step3Sub.textContent = 'Scan QRIS di bawah untuk melakukan pembayaran';
                    step3Inst.innerHTML = `
                        <li>Scan <strong>QRIS</strong> di atas sesuai total nominal (<strong style="color:#b5451b;">${formattedTotal}</strong>)</li>
                        <li>Tunjukkan bukti bayar &amp; sebutkan kode <strong>#${result.order_id}</strong> ke kasir</li>
                        <li>Kasir konfirmasi → pesananmu <strong>langsung diproses</strong></li>
                    `;
                } else {
                    qrisBox.style.display = 'none';
                    step3Sub.textContent = 'Simpan kode pesanan ini & bayar langsung di kasir';
                    step3Inst.innerHTML = `
                        <li>Datang ke meja kasir &amp; sebutkan kode <strong>#${result.order_id}</strong></li>
                        <li>Bayar tunai sebesar <strong style="color:#b5451b;">${formattedTotal}</strong></li>
                        <li>Kasir konfirmasi → pesananmu <strong>langsung diproses</strong></li>
                    `;
                }

                // Simpan otomatis ke Riwayat Pesanan pelanggan
                const waktuSekarang = new Date().toLocaleString('id-ID', {
                    day: '2-digit', month: 'short', year: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                });
                simpanKeRiwayatPesanan({
                    id: result.order_id,
                    nama_pelanggan: namaPelanggan,
                    items: items,
                    raw_items: rawItemsSnapshot,
                    total_harga: total,
                    metode_bayar: metodeBayarDipilih,
                    waktu: waktuSekarang,
                    dibatalkan: false
                });

                localStorage.removeItem(STORAGE_KEY_CART);
                localStorage.setItem(STORAGE_KEY_LAST_ORDER, String(result.order_id));

                // Reset tombol bayar & batalkan
                tombolBayar.disabled = false;
                tombolBayar.textContent = 'Buat Pesanan & Bayar';
                const btnCancel = document.getElementById('btn-cancel-order-step3');
                if (btnCancel) {
                    btnCancel.disabled = false;
                    btnCancel.textContent = '❌ Batalkan Pesanan';
                }

                mulaiTimerExpired(15 * 60);
                gantiStep(3);
            } catch (err) {
                status.textContent = 'Gagal mengirim pesanan, coba lagi.';
                status.style.color = '#c0392b';
                status.style.display = 'block';
                tombolBayar.disabled = false;
                tombolBayar.textContent = 'Buat Pesanan & Bayar';
            }
        }

        async function batalkanPesananSaatBayar() {
            if (!currentOrderId) {
                selesaiPesan();
                return;
            }

            const setuju = await bukaConfirmBatal(currentOrderId);
            if (!setuju) return;

            const btnCancel = document.getElementById('btn-cancel-order-step3');
            if (btnCancel) {
                btnCancel.disabled = true;
                btnCancel.textContent = 'Membatalkan...';
            }

            try {
                const res = await fetch('order-service.php', {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: currentOrderId,
                        action: 'payment',
                        status: 'gagal'
                    })
                });
                const json = await res.json();

                if (!res.ok || !json.success) {
                    throw new Error('Gagal membatalkan pesanan');
                }

                tandaiRiwayatDibatalkan(currentOrderId);
                const cancelledId = currentOrderId;
                currentOrderId = null;

                if (timerInterval) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                }

                Object.keys(keranjang).forEach((k) => delete keranjang[k]);
                cartCounter = 0;
                localStorage.removeItem(STORAGE_KEY_CART);
                document.getElementById('input-nama').value = '';

                document.getElementById('checkout-overlay').style.display = 'none';
                document.getElementById('status-pesan').style.display = 'none';
                perbaruiStickyBar();
                tampilkanToast(`❌ Pesanan #${cancelledId} berhasil dibatalkan`);
            } catch (err) {
                tampilkanGlassAlert('Gagal membatalkan pesanan. Silakan coba lagi atau hubungi kasir.', 'Gagal Membatalkan', '⚠️');
                if (btnCancel) {
                    btnCancel.disabled = false;
                    btnCancel.textContent = '❌ Batalkan Pesanan';
                }
            }
        }

        function mulaiTimerExpired(detik) {
            const el = document.getElementById('timer-expired');
            if (timerInterval) clearInterval(timerInterval);

            let sisa = detik;
            const update = () => {
                const m = Math.floor(sisa / 60).toString().padStart(2, '0');
                const s = (sisa % 60).toString().padStart(2, '0');
                el.textContent = `${m}:${s}`;

                if (sisa <= 0) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    el.textContent = 'EXPIRED';
                    el.style.color = '#c0392b';
                    return;
                }
                sisa--;
            };
            update();
            timerInterval = setInterval(update, 1000);
        }

        function selesaiPesan() {
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }

            currentOrderId = null;
            Object.keys(keranjang).forEach((k) => delete keranjang[k]);
            cartCounter = 0;
            localStorage.removeItem(STORAGE_KEY_CART);
            document.getElementById('input-nama').value = '';

            document.getElementById('checkout-overlay').style.display = 'none';
            document.getElementById('status-pesan').style.display = 'none';
            perbaruiStickyBar();
            tampilkanToast('✅ Pesanan tersimpan di Riwayat!');
        }

        window.addEventListener('scroll', () => {
            const btnTop = document.getElementById('btn-back-to-top');
            if (!btnTop) return;
            if (window.scrollY > 280) {
                btnTop.classList.add('show');
            } else {
                btnTop.classList.remove('show');
            }
        });

        function salinKodePesanan() {
            const kode = document.getElementById('kode-pesanan')?.textContent?.trim() || '';
            if (!kode) return;
            navigator.clipboard.writeText(kode).then(() => {
                tampilkanToast(`📋 Kode ${kode} berhasil disalin!`);
            });
        }
    </script>
</body>
</html>
```[cite: 18, 19]