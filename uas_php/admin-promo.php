<?php
require_once __DIR__ . '/promo-service.php';

// === ENDPOINT UPLOAD FOTO LOKAL (MULTIPART FORM-DATA) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_menu'])) {
    header('Content-Type: application/json');
    $file = $_FILES['foto_menu'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file gambar.']);
        exit;
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif'
    ];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedMime[$mime])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Format gambar harus JPG, PNG, atau WEBP.']);
        exit;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Ukuran gambar maksimal 5MB.']);
        exit;
    }

    $uploadDir = __DIR__ . '/uploads/menu';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = 'menu_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMime[$mime];
    $destPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file ke folder uploads/menu.']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'url'     => 'uploads/menu/' . $filename,
        'message' => 'Foto berhasil diunggah!'
    ]);
    exit;
}

// === ENDPOINT AJAX JSON (POST / PATCH / DELETE) ===
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Content-Type: application/json');
    $method = $_SERVER['REQUEST_METHOD'];
    $payload = json_decode(file_get_contents('php://input'), true) ?: [];
    $target = $payload['target'] ?? 'promo';

    // === A. SIMPAN PROMO MINGGUAN ===
    if ($target === 'promo' && $method === 'POST') {
        $items = $payload['promos'] ?? [];
        if (!is_array($items) || empty($items)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data promo tidak valid.']);
            exit;
        }

        $berhasilSemua = true;
        $lastError = '';
        foreach ($items as $row) {
            $hari = trim((string) ($row['hari'] ?? ''));
            if ($hari === '') continue;

            $dataUpdate = [
                'judul'     => trim((string) ($row['judul'] ?? '')),
                'produk'    => trim((string) ($row['produk'] ?? '')),
                'persen'    => (int) ($row['persen'] ?? 0),
                'deskripsi' => trim((string) ($row['deskripsi'] ?? ''))
            ];

            if (function_exists('updatePromoByDay')) {
                $ok = updatePromoByDay($hari, $dataUpdate);
            } else {
                $res = supabaseRequest('PATCH', 'promo_harian?hari=eq.' . rawurlencode($hari), $dataUpdate);
                $ok = ($res['error'] === null);
                if (!$ok) $lastError = (string) $res['error'];
            }

            if (!$ok) $berhasilSemua = false;
        }

        echo json_encode([
            'success' => $berhasilSemua,
            'message' => $berhasilSemua
                ? 'Semua perubahan promo berhasil disimpan!'
                : 'Gagal menyimpan promo' . ($lastError !== '' ? ': ' . $lastError : '.')
        ]);
        exit;
    }

    // === B. KELOLA MENU, HARGA & OPSI VARIAN (POST / PATCH / DELETE) ===
    if ($target === 'menu') {
        if ($method === 'POST') {
            $nama = trim((string) ($payload['nama'] ?? ''));
            $harga = (float) ($payload['harga'] ?? 0);
            $deskripsi = trim((string) ($payload['deskripsi'] ?? ''));
            $imageUrl = trim((string) ($payload['image_url'] ?? ''));
            $tersedia = isset($payload['tersedia']) ? (bool) $payload['tersedia'] : true;
            $opsi = isset($payload['opsi']) && is_array($payload['opsi']) ? $payload['opsi'] : [];

            if ($nama === '' || $harga <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nama menu dan harga wajib diisi.']);
                exit;
            }

            $bodyInsert = [
                'nama'      => $nama,
                'harga'     => $harga,
                'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
                'image_url' => $imageUrl !== '' ? $imageUrl : null,
                'tersedia'  => $tersedia,
                'opsi'      => !empty($opsi) ? $opsi : null
            ];

            $res = supabaseRequest('POST', 'menu_produk', $bodyInsert);

            // Fallback otomatis jika kolom 'tersedia' belum ada di Supabase
            if ($res['error'] !== null && stripos((string) $res['error'], 'tersedia') !== false) {
                unset($bodyInsert['tersedia']);
                $res = supabaseRequest('POST', 'menu_produk', $bodyInsert);
            }

            if ($res['error'] !== null) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Gagal menambah menu: ' . $res['error']]);
                exit;
            }

            echo json_encode(['success' => true, 'message' => "Menu \"$nama\" berhasil ditambahkan!"]);
            exit;
        }

        if ($method === 'PATCH') {
            $id = (int) ($payload['id'] ?? 0);
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID menu tidak valid.']);
                exit;
            }

            $dataUpdate = [];
            if (isset($payload['nama'])) $dataUpdate['nama'] = trim((string) $payload['nama']);
            if (isset($payload['harga'])) $dataUpdate['harga'] = (float) $payload['harga'];
            if (array_key_exists('deskripsi', $payload)) {
                $desk = trim((string) $payload['deskripsi']);
                $dataUpdate['deskripsi'] = $desk !== '' ? $desk : null;
            }
            if (array_key_exists('image_url', $payload)) {
                $img = trim((string) $payload['image_url']);
                $dataUpdate['image_url'] = $img !== '' ? $img : null;
            }
            if (isset($payload['tersedia'])) $dataUpdate['tersedia'] = (bool) $payload['tersedia'];
            if (array_key_exists('opsi', $payload)) {
                $opsiArr = is_array($payload['opsi']) ? $payload['opsi'] : [];
                $dataUpdate['opsi'] = !empty($opsiArr) ? $opsiArr : null;
            }

            $res = supabaseRequest('PATCH', 'menu_produk?id=eq.' . $id, $dataUpdate);

            if ($res['error'] !== null && stripos((string) $res['error'], 'tersedia') !== false) {
                unset($dataUpdate['tersedia']);
                $res = supabaseRequest('PATCH', 'menu_produk?id=eq.' . $id, $dataUpdate);
            }

            if ($res['error'] !== null) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Gagal update: ' . $res['error']]);
                exit;
            }

            echo json_encode(['success' => true, 'message' => 'Menu, harga & opsi varian berhasil diperbarui!']);
            exit;
        }

        if ($method === 'DELETE') {
            $id = (int) ($payload['id'] ?? 0);
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID menu tidak valid.']);
                exit;
            }

            $res = supabaseRequest('DELETE', 'menu_produk?id=eq.' . $id);
            if ($res['error'] !== null) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus: ' . $res['error']]);
                exit;
            }

            echo json_encode(['success' => true, 'message' => 'Menu berhasil dihapus.']);
            exit;
        }
    }
}

// Ambil seluruh menu & promo dari Supabase
$resAllMenu = supabaseRequest('GET', 'menu_produk?select=*&order=id.asc');
$semuaMenu = ($resAllMenu['error'] === null && is_array($resAllMenu['data'])) ? $resAllMenu['data'] : [];

$resPromos = supabaseRequest('GET', 'promo_harian?select=*');
$promosRaw = ($resPromos['error'] === null && is_array($resPromos['data'])) ? $resPromos['data'] : [];

$urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$promoByHari = [];
foreach ($promosRaw as $p) {
    if (!empty($p['hari'])) {
        $promoByHari[strtolower(trim($p['hari']))] = $p;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warkop Pojok | Panel Pemilik Usaha</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-tab-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .admin-tab-btn {
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.9);
            color: #5c2d1c;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 22px;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(56, 24, 12, 0.06);
            transition: all 0.2s ease;
        }
        .admin-tab-btn:hover { background: rgba(255, 255, 255, 0.92); }
        .admin-tab-btn.active {
            background: linear-gradient(135deg, #703520, #38180c);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.35);
            box-shadow: 0 8px 20px rgba(56, 24, 12, 0.22);
        }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; animation: fadeIn 0.2s ease; }

        /* Kartu Promo */
        .promo-day-card {
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 20px 22px;
            margin-bottom: 16px;
            box-shadow: 0 8px 22px rgba(56, 24, 12, 0.06);
            position: relative;
        }
        .promo-day-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px dashed rgba(92, 45, 28, 0.16);
        }
        .promo-day-badge {
            background: linear-gradient(135deg, #703520, #38180c);
            color: #fff;
            font-weight: 700;
            font-size: 13.5px;
            padding: 5px 15px;
            border-radius: 999px;
        }
        .promo-fields-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 12px;
        }
        .promo-field label, .form-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #5c2d1c;
            margin-bottom: 5px;
        }
        .promo-field input, .form-field input, .form-field textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: 14px;
            border: 1px solid rgba(92, 45, 28, 0.18);
            background: rgba(255, 255, 255, 0.88);
            font-family: inherit;
            font-size: 13.5px;
            color: #261008;
        }
        .promo-field input:focus, .form-field input:focus, .form-field textarea:focus {
            outline: none;
            border-color: #5c2d1c;
            background: #fff;
        }

        /* Upload & Preview Gambar */
        .img-preview-box {
            width: 100%;
            height: 140px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px dashed rgba(92, 45, 28, 0.25);
            background: rgba(255, 255, 255, 0.7);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .img-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .btn-upload-foto {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 14px;
            border: 1.5px dashed #5c2d1c;
            background: rgba(255, 255, 255, 0.85);
            color: #5c2d1c;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            margin-bottom: 8px;
            transition: all 0.2s ease;
        }
        .btn-upload-foto:hover {
            background: #5c2d1c;
            color: #fff;
        }

        /* Editor Grup Opsi & Varian */
        .opsi-editor-section {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1.5px dashed rgba(92, 45, 28, 0.2);
        }
        .opsi-editor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .btn-add-grup {
            background: linear-gradient(135deg, #27ae60, #1e8449);
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-add-grup:hover { filter: brightness(1.08); }

        .opsi-grup-card {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(92, 45, 28, 0.2);
            border-radius: 16px;
            padding: 12px;
            margin-bottom: 12px;
        }
        .opsi-grup-top {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }
        .opsi-grup-top input[type="text"] {
            flex: 1;
            min-width: 140px;
            padding: 7px 11px;
            border-radius: 10px;
            border: 1px solid rgba(92, 45, 28, 0.25);
            font-size: 13px;
            font-weight: 700;
        }
        .opsi-wajib-label {
            display: inline-flex !important;
            align-items: center;
            gap: 5px;
            font-size: 12px !important;
            margin: 0 !important;
            cursor: pointer;
            background: #dcf3e3;
            color: #1e7e34 !important;
            padding: 5px 10px;
            border-radius: 999px;
        }
        .btn-del-grup {
            background: #fde2e1;
            color: #c0392b;
            border: none;
            border-radius: 10px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-del-grup:hover { background: #c0392b; color: #fff; }

        .opsi-item-row {
            display: flex;
            gap: 6px;
            align-items: center;
            margin-bottom: 6px;
        }
        .opsi-item-row input[type="text"] {
            flex: 1.5;
            padding: 7px 10px;
            border-radius: 10px;
            border: 1px solid rgba(92, 45, 28, 0.18);
            font-size: 12.5px;
        }
        .opsi-item-row input[type="number"] {
            flex: 1;
            min-width: 85px;
            padding: 7px 10px;
            border-radius: 10px;
            border: 1px solid rgba(92, 45, 28, 0.18);
            font-size: 12.5px;
        }
        .btn-del-pilihan {
            background: none;
            border: none;
            color: #c0392b;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 8px;
        }
        .btn-add-pilihan {
            background: rgba(92, 45, 28, 0.09);
            color: #5c2d1c;
            border: 1px dashed rgba(92, 45, 28, 0.35);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            margin-top: 4px;
        }
        .btn-add-pilihan:hover { background: #5c2d1c; color: #fff; }

        /* Custom Liquid Glass Dropdown */
        .glass-select-wrap { position: relative; width: 100%; }
        .glass-select-trigger {
            width: 100%; padding: 10px 14px; border-radius: 14px;
            border: 1px solid rgba(92, 45, 28, 0.18); background: rgba(255, 255, 255, 0.88);
            font-family: inherit; font-size: 13.5px; color: #261008;
            text-align: left; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
        }
        .glass-select-menu {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0;
            background: rgba(255, 252, 247, 0.96); backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.95); border-radius: 18px;
            padding: 6px; max-height: 220px; overflow-y: auto;
            box-shadow: 0 18px 40px rgba(38, 16, 8, 0.22); z-index: 900; display: none;
        }
        .glass-select-wrap.open .glass-select-menu { display: block; }
        .glass-select-option {
            padding: 9px 12px; border-radius: 12px; font-size: 13.5px;
            color: #261008; cursor: pointer; display: flex; justify-content: space-between;
        }
        .glass-select-option:hover { background: rgba(92, 45, 28, 0.09); }
        .glass-select-option.selected {
            background: linear-gradient(135deg, #703520, #38180c); color: #fff; font-weight: 700;
        }

        /* Grid Menu & Harga */
        .menu-toolbar-admin {
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px; margin-bottom: 20px;
        }
        .search-menu-admin {
            padding: 10px 16px; border-radius: 999px;
            border: 1px solid rgba(92, 45, 28, 0.2); background: rgba(255, 255, 255, 0.88);
            font-family: inherit; font-size: 13.5px; min-width: 230px;
        }
        .menu-admin-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(265px, 1fr)); gap: 16px;
        }
        .menu-admin-card {
            background: rgba(255, 255, 255, 0.72); border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 8px 22px rgba(56, 24, 12, 0.07);
        }
        .menu-admin-card.habis { opacity: 0.72; }
        .menu-admin-img { width: 100%; height: 145px; object-fit: cover; display: block; background: #f4ece4; }
        .menu-admin-body { padding: 16px; display: flex; flex-direction: column; flex: 1; }
        .badge-stok { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }
        .badge-stok.ready { background: #dcf3e3; color: #1e7e34; }
        .badge-stok.empty { background: #fde2e1; color: #c0392b; }

        .quick-price-row {
            display: flex; gap: 6px; align-items: center; margin: 10px 0;
        }
        .quick-price-input {
            flex: 1; padding: 8px 12px; border-radius: 12px;
            border: 1px solid rgba(92, 45, 28, 0.22); background: #fff;
            font-weight: 700; color: #c04b1e; font-size: 14px;
        }
        .btn-quick-save {
            background: #27ae60; color: #fff; border: none; border-radius: 12px;
            padding: 8px 12px; font-weight: 700; font-size: 12.5px; cursor: pointer;
        }
        .btn-quick-save:hover { background: #219150; }

        .card-btn-row { display: flex; gap: 8px; margin-top: auto; padding-top: 8px; }
        .btn-mini-edit {
            flex: 1; background: rgba(255, 255, 255, 0.9); border: 1px solid rgba(92, 45, 28, 0.25);
            color: #5c2d1c; font-weight: 700; font-size: 12.5px; padding: 8px 12px;
            border-radius: 999px; cursor: pointer;
        }
        .btn-mini-edit:hover { background: #5c2d1c; color: #fff; }
        .btn-mini-del {
            background: rgba(253, 226, 225, 0.85); border: 1px solid rgba(192, 57, 43, 0.25);
            color: #c0392b; font-weight: 700; font-size: 12.5px; padding: 8px 13px;
            border-radius: 999px; cursor: pointer;
        }
        .btn-mini-del:hover { background: #c0392b; color: #fff; }

        /* Modal Liquid Glass */
        .glass-modal-overlay {
            position: fixed; inset: 0; background: rgba(20, 8, 3, 0.54);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 2500; padding: 16px;
        }
        .glass-modal-overlay.show { display: flex; animation: fadeIn 0.18s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .glass-modal-card {
            background: linear-gradient(145deg, rgba(255, 253, 249, 0.97), rgba(255, 245, 232, 0.94));
            backdrop-filter: blur(28px) saturate(200%); border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 26px; padding: 24px 22px; max-width: 520px; width: 100%;
            max-height: 92vh; overflow-y: auto;
            box-shadow: 0 24px 55px rgba(38, 16, 8, 0.3);
        }
        .form-field { margin-bottom: 13px; text-align: left; }
        .glass-modal-actions { display: flex; gap: 10px; margin-top: 18px; }
        .glass-modal-actions button { flex: 1; padding: 11px 16px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .btn-modal-batal {
            background: rgba(255, 255, 255, 0.85); border: 1px solid rgba(92, 45, 28, 0.25); color: #5c2d1c;
        }
        .btn-modal-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b) !important; color: #fff !important; border: none;
        }

        #glass-toast {
            position: fixed; top: 24px; right: 20px; z-index: 3500;
            background: linear-gradient(135deg, rgba(46, 20, 10, 0.88), rgba(28, 11, 5, 0.94));
            backdrop-filter: blur(18px); border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff; padding: 12px 20px; border-radius: 999px;
            font-size: 13.5px; font-weight: 600; box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
            opacity: 0; transform: translateY(-14px); pointer-events: none;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            max-width: 90vw;
        }
        #glass-toast.show { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="admin-body">

    <div id="glass-toast">✨ Perubahan disimpan</div>

    <!-- Modal Konfirmasi Simpan Promo -->
    <div id="glass-confirm-overlay" class="glass-modal-overlay">
        <div class="glass-modal-card" style="text-align:center; max-width:420px;">
            <span style="font-size: 44px; display: block; margin-bottom: 10px;">💾</span>
            <h4 style="font-family: 'Playfair Display', serif; color: #261008; font-size: 21px; margin: 0 0 8px 0;">Simpan Perubahan Promo?</h4>
            <p style="color: #5c483d; font-size: 14px; line-height: 1.55; margin: 0;">Perubahan diskon mingguan akan langsung diterapkan di halaman Home dan Menu pengunjung.</p>
            <div class="glass-modal-actions">
                <button type="button" class="btn-modal-batal" onclick="tutupConfirm(false)">Batal</button>
                <button type="button" class="btn-save" onclick="tutupConfirm(true)">Ya, Simpan</button>
            </div>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Menu, Harga & Opsi Varian -->
    <div id="menu-form-overlay" class="glass-modal-overlay">
        <div class="glass-modal-card">
            <h4 id="menu-modal-title" style="font-family:'Playfair Display',serif; color:#261008; font-size:21px; margin:0 0 16px 0; text-align:center;">
                ➕ Tambah Menu Baru
            </h4>
            <form id="form-menu-item" onsubmit="simpanMenuModal(event)">
                <input type="hidden" id="menu-id" value="">

                <div class="form-field">
                    <label for="menu-nama">Nama Menu *</label>
                    <input type="text" id="menu-nama" placeholder="Contoh: Mie Yamin Biasa" required>
                </div>

                <div class="form-field">
                    <label for="menu-harga">Harga Dasar (Rp) *</label>
                    <input type="number" id="menu-harga" min="500" step="500" placeholder="Contoh: 13000" required>
                </div>

                <div class="form-field">
                    <label for="menu-deskripsi">Deskripsi Singkat</label>
                    <textarea id="menu-deskripsi" rows="2" placeholder="Deskripsi rasa atau penyajian menu..."></textarea>
                </div>

                <div class="form-field">
                    <label>Foto Menu</label>
                    <div class="img-preview-box">
                        <img id="menu-img-preview" src="https://via.placeholder.com/400x250?text=Preview+Menu" alt="Preview Gambar">
                    </div>
                    <input type="file" id="menu-file-input" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="uploadFotoMenu(this)">
                    <button type="button" id="btn-upload-foto" class="btn-upload-foto" onclick="document.getElementById('menu-file-input').click()">
                        📸 Pilih Foto dari Perangkat
                    </button>
                    <input type="text" id="menu-image" placeholder="Atau tempel URL gambar langsung (.jpg / .png)" oninput="updatePreviewDariUrl(this.value)">
                </div>

                <!-- EDITOR OPSI / VARIAN MENU -->
                <div class="opsi-editor-section">
                    <div class="opsi-editor-header">
                        <label style="margin:0; font-size:13.5px;">🎛️ Opsi / Varian Pilihan Menu</label>
                        <button type="button" class="btn-add-grup" onclick="tambahGrupOpsi()">+ Tambah Grup Opsi</button>
                    </div>
                    <p style="font-size:11.5px; color:#77655a; margin:0 0 10px 0;">
                        Atur varian seperti <em>Varian Rasa, Level Pedas, Topping</em> beserta tambahan harga (isi <code>0</code> jika gratis).
                    </p>
                    <div id="opsi-groups-container"></div>
                </div>

                <div class="form-field" style="display:flex; align-items:center; gap:8px; margin-top:12px;">
                    <input type="checkbox" id="menu-tersedia" checked style="width:18px; height:18px; accent-color:#5c2d1c;">
                    <label for="menu-tersedia" style="margin:0; cursor:pointer;">Menu Tersedia (Tampil di halaman pemesan)</label>
                </div>

                <div class="glass-modal-actions">
                    <button type="button" class="btn-modal-batal" onclick="tutupModalMenu()">Batal</button>
                    <button type="submit" id="btn-simpan-menu" class="btn-save">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Menu -->
    <div id="delete-confirm-overlay" class="glass-modal-overlay">
        <div class="glass-modal-card" style="text-align:center; max-width:420px;">
            <span style="font-size:44px; display:block; margin-bottom:10px;">🗑️</span>
            <h4 style="font-family:'Playfair Display',serif; color:#261008; font-size:21px; margin:0 0 8px 0;">Hapus Menu Ini?</h4>
            <p id="delete-confirm-msg" style="color:#5c483d; font-size:14px; line-height:1.55; margin:0;">Menu akan dihapus permanen.</p>
            <div class="glass-modal-actions">
                <button type="button" class="btn-modal-batal" onclick="tutupConfirmHapus(false)">Batal</button>
                <button type="button" class="btn-modal-danger" onclick="tutupConfirmHapus(true)">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <header class="admin-header">
        <h2>Warkop Pojok</h2>
        <p>Panel Pemilik Usaha &mdash; Kelola Promo, Harga &amp; Varian Menu</p>
    </header>

    <main class="admin-main" style="max-width: 960px;">

        <div class="admin-tab-bar">
            <button type="button" class="admin-tab-btn active" id="tab-btn-menu" onclick="gantiTabAdmin('menu')">
                💰 Atur Harga, Varian &amp; Menu
            </button>
            <button type="button" class="admin-tab-btn" id="tab-btn-promo" onclick="gantiTabAdmin('promo')">
                🔥 Kelola Promo Harian
            </button>
        </div>

        <!-- PANEL 1: ATUR HARGA & MENU -->
        <section id="panel-menu" class="tab-panel active">
            <div class="menu-toolbar-admin">
                <input type="text" id="search-admin-menu" class="search-menu-admin" placeholder="🔍 Cari nama menu..." oninput="filterAdminMenu()">
                <button type="button" class="btn-save" onclick="bukaModalTambah()">➕ Tambah Menu Baru</button>
            </div>

            <div class="menu-admin-grid">
                <?php if (empty($semuaMenu)): ?>
                    <p style="text-align:center; color:#888; grid-column:1/-1; padding:30px;">Belum ada data menu di tabel <code>menu_produk</code>.</p>
                <?php else: ?>
                    <?php foreach ($semuaMenu as $item): ?>
                        <?php
                        $isReady = !isset($item['tersedia']) || (bool) $item['tersedia'];
                        $opsiArr = is_string($item['opsi'] ?? null)
                            ? (json_decode($item['opsi'], true) ?: [])
                            : (is_array($item['opsi'] ?? null) ? $item['opsi'] : []);
                        $jumlahGrupOpsi = count($opsiArr);
                        $itemJson = htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="menu-admin-card <?= $isReady ? '' : 'habis' ?>" data-nama="<?= htmlspecialchars(strtolower((string) $item['nama'])) ?>">
                            <img class="menu-admin-img"
                                 src="<?= htmlspecialchars((string) ($item['image_url'] ?: 'https://via.placeholder.com/400x250?text=Warkop+Pojok')) ?>"
                                 alt="<?= htmlspecialchars((string) $item['nama']) ?>">
                            <div class="menu-admin-body">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; gap:6px; flex-wrap:wrap;">
                                    <span style="font-size:11.5px; font-weight:700; color:#77655a;">#<?= (int) $item['id'] ?></span>
                                    <div style="display:flex; gap:5px; align-items:center;">
                                        <?php if ($jumlahGrupOpsi > 0): ?>
                                            <span style="font-size:10.5px; font-weight:700; background:#fff3cd; color:#856404; padding:3px 8px; border-radius:999px;">
                                                🎛️ <?= $jumlahGrupOpsi ?> Opsi
                                            </span>
                                        <?php endif; ?>
                                        <span class="badge-stok <?= $isReady ? 'ready' : 'empty' ?>">
                                            <?= $isReady ? '✓ Tersedia' : '✕ Habis' ?>
                                        </span>
                                    </div>
                                </div>
                                <h3 style="margin:0 0 6px 0; color:#261008; font-size:17px;"><?= htmlspecialchars((string) $item['nama']) ?></h3>

                                <label style="font-size:11.5px; font-weight:700; color:#5c2d1c;">Harga (Rp):</label>
                                <div class="quick-price-row">
                                    <input type="number" class="quick-price-input" id="harga-cepat-<?= (int) $item['id'] ?>" value="<?= (int) $item['harga'] ?>" min="500" step="500">
                                    <button type="button" class="btn-quick-save" onclick="simpanHargaCepat(<?= (int) $item['id'] ?>, '<?= htmlspecialchars((string) $item['nama'], ENT_QUOTES) ?>')">Simpan</button>
                                </div>

                                <div class="card-btn-row">
                                    <button type="button" class="btn-mini-edit" onclick='bukaModalEdit(<?= $itemJson ?>)'>✏️ Edit Menu &amp; Opsi</button>
                                    <button type="button" class="btn-mini-del" onclick="hapusMenu(<?= (int) $item['id'] ?>, '<?= htmlspecialchars((string) $item['nama'], ENT_QUOTES) ?>')">🗑️</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- PANEL 2: KELOLA PROMO HARIAN -->
        <section id="panel-promo" class="tab-panel">
            <h3 class="admin-title">Form Pengaturan Diskon &amp; Promo Harian</h3>
            <p class="admin-desc">
                Ubah isi di bawah sesuai promo untuk tiap hari, lalu klik tombol <strong>"Simpan Semua Perubahan"</strong>.
            </p>

            <form id="admin-promo-form" onsubmit="simpanSemuaPromo(event)">
                <div id="promo-inputs-container">
                    <?php if (empty($promoByHari)): ?>
                        <p style="text-align:center; color:#c0392b; padding:20px;">Data promo belum ditemukan di tabel <code>promo_harian</code> Supabase.</p>
                    <?php else: ?>
                        <?php foreach ($urutanHari as $hari): ?>
                            <?php
                            $key = strtolower($hari);
                            $row = $promoByHari[$key] ?? ['hari' => $hari, 'judul' => '', 'produk' => '', 'persen' => 0, 'deskripsi' => ''];
                            $selectedProduk = (string) ($row['produk'] ?? '');
                            ?>
                            <div class="promo-day-card" data-hari="<?= htmlspecialchars($row['hari'] ?: $hari) ?>">
                                <div class="promo-day-header">
                                    <span class="promo-day-badge">📅 Hari <?= htmlspecialchars($row['hari'] ?: $hari) ?></span>
                                    <span style="font-size:12px; color:#77655a;">Diskon aktif otomatis setiap hari <?= htmlspecialchars($row['hari'] ?: $hari) ?></span>
                                </div>

                                <div class="promo-fields-grid">
                                    <div class="promo-field">
                                        <label>Judul Promo</label>
                                        <input type="text" class="inp-judul" value="<?= htmlspecialchars((string) ($row['judul'] ?? '')) ?>" placeholder="Contoh: Promo Kopi Pagi">
                                    </div>

                                    <div class="promo-field">
                                        <label>Menu yang Didiskon</label>
                                        <div class="glass-select-wrap">
                                            <input type="hidden" class="inp-produk" value="<?= htmlspecialchars($selectedProduk) ?>">
                                            <button type="button" class="glass-select-trigger" onclick="toggleGlassSelect(this)">
                                                <span class="trigger-label"><?= $selectedProduk !== '' ? htmlspecialchars($selectedProduk) : '-- Pilih Menu --' ?></span>
                                                <span style="font-size: 11px; opacity: 0.7;">▼</span>
                                            </button>
                                            <div class="glass-select-menu">
                                                <div class="glass-select-option <?= $selectedProduk === '' ? 'selected' : '' ?>"
                                                     data-value=""
                                                     onclick="pilihGlassOption(this)">
                                                    <span>-- Pilih Menu --</span>
                                                </div>
                                                <?php foreach ($semuaMenu as $prod): ?>
                                                    <?php $isSel = strcasecmp($selectedProduk, (string) $prod['nama']) === 0; ?>
                                                    <div class="glass-select-option <?= $isSel ? 'selected' : '' ?>"
                                                         data-value="<?= htmlspecialchars($prod['nama']) ?>"
                                                         onclick="pilihGlassOption(this)">
                                                        <span><?= htmlspecialchars($prod['nama']) ?></span>
                                                        <?php if ($isSel): ?><span>✓</span><?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="promo-field">
                                        <label>Persentase Diskon (%)</label>
                                        <input type="number" class="inp-persen" min="0" max="100" value="<?= (int) ($row['persen'] ?? 0) ?>">
                                    </div>

                                    <div class="promo-field" style="grid-column: 1 / -1;">
                                        <label>Deskripsi Singkat Promo</label>
                                        <input type="text" class="inp-deskripsi" value="<?= htmlspecialchars((string) ($row['deskripsi'] ?? '')) ?>" placeholder="Contoh: Nikmati potongan spesial untuk menemani harimu!">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="btn-save-container" style="margin-top: 24px; text-align: center;">
                    <button type="submit" id="btn-submit-promo" class="btn-save" style="padding: 13px 34px;">Simpan Semua Perubahan</button>
                </div>
            </form>
        </section>

    </main>

    <script>
        let confirmResolver = null;
        let deleteResolver = null;
        let toastTimer = null;
        let editorOpsiData = [];
        const PLACEHOLDER_IMG = 'https://via.placeholder.com/400x250?text=Preview+Menu';

        function gantiTabAdmin(tab) {
            document.getElementById('tab-btn-menu').classList.toggle('active', tab === 'menu');
            document.getElementById('tab-btn-promo').classList.toggle('active', tab === 'promo');
            document.getElementById('panel-menu').classList.toggle('active', tab === 'menu');
            document.getElementById('panel-promo').classList.toggle('active', tab === 'promo');
        }

        function tampilkanToast(pesan) {
            const el = document.getElementById('glass-toast');
            el.textContent = pesan;
            el.classList.add('show');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.remove('show'), 3200);
        }

        function escapeAttr(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        /* === EDITOR GRUP OPSI / VARIAN === */
        function renderEditorOpsi() {
            const container = document.getElementById('opsi-groups-container');
            if (!editorOpsiData || editorOpsiData.length === 0) {
                container.innerHTML = `<p style="text-align:center; font-size:12px; color:#999; padding:10px; background:rgba(255,255,255,0.5); border-radius:12px; margin:0;">Belum ada opsi varian (menu langsung masuk keranjang saat diklik +).</p>`;
                return;
            }

            container.innerHTML = editorOpsiData.map((grup, gIdx) => {
                const pilihanHtml = (grup.pilihan || []).map((pil, pIdx) => {
                    const label = typeof pil === 'string' ? pil : (pil.label || '');
                    const tambahan = typeof pil === 'object' && pil !== null ? (Number(pil.tambahan) || 0) : 0;
                    return `
                        <div class="opsi-item-row">
                            <input type="text" placeholder="Nama pilihan (misal: Pedas)"
                                value="${escapeAttr(label)}"
                                oninput="updatePilihanLabel(${gIdx}, ${pIdx}, this.value)">
                            <input type="number" min="0" step="500" placeholder="+Harga (0)"
                                value="${tambahan}"
                                oninput="updatePilihanHarga(${gIdx}, ${pIdx}, this.value)">
                            <button type="button" class="btn-del-pilihan" onclick="hapusPilihanOpsi(${gIdx}, ${pIdx})" title="Hapus pilihan">&times;</button>
                        </div>
                    `;
                }).join('');

                return `
                    <div class="opsi-grup-card">
                        <div class="opsi-grup-top">
                            <input type="text" placeholder="Judul Grup (misal: Level Pedas)"
                                value="${escapeAttr(grup.nama || '')}"
                                oninput="updateGrupNama(${gIdx}, this.value)">
                            <label class="opsi-wajib-label">
                                <input type="checkbox" ${grup.wajib ? 'checked' : ''} onchange="updateGrupWajib(${gIdx}, this.checked)" style="width:14px; height:14px; accent-color:#1e7e34;">
                                Wajib
                            </label>
                            <button type="button" class="btn-del-grup" onclick="hapusGrupOpsi(${gIdx})">Hapus Grup</button>
                        </div>
                        ${pilihanHtml}
                        <button type="button" class="btn-add-pilihan" onclick="tambahPilihanOpsi(${gIdx})">+ Tambah Pilihan</button>
                    </div>
                `;
            }).join('');
        }

        function tambahGrupOpsi() {
            editorOpsiData.push({
                nama: '',
                wajib: true,
                pilihan: [{ label: '', tambahan: 0 }]
            });
            renderEditorOpsi();
        }

        function hapusGrupOpsi(gIdx) {
            editorOpsiData.splice(gIdx, 1);
            renderEditorOpsi();
        }

        function updateGrupNama(gIdx, val) {
            if (editorOpsiData[gIdx]) editorOpsiData[gIdx].nama = val;
        }

        function updateGrupWajib(gIdx, checked) {
            if (editorOpsiData[gIdx]) editorOpsiData[gIdx].wajib = checked;
        }

        function tambahPilihanOpsi(gIdx) {
            if (!editorOpsiData[gIdx]) return;
            if (!Array.isArray(editorOpsiData[gIdx].pilihan)) editorOpsiData[gIdx].pilihan = [];
            editorOpsiData[gIdx].pilihan.push({ label: '', tambahan: 0 });
            renderEditorOpsi();
        }

        function hapusPilihanOpsi(gIdx, pIdx) {
            if (!editorOpsiData[gIdx]) return;
            editorOpsiData[gIdx].pilihan.splice(pIdx, 1);
            renderEditorOpsi();
        }

        function updatePilihanLabel(gIdx, pIdx, val) {
            const p = editorOpsiData[gIdx]?.pilihan[pIdx];
            if (typeof p === 'string') {
                editorOpsiData[gIdx].pilihan[pIdx] = { label: val, tambahan: 0 };
            } else if (p) {
                p.label = val;
            }
        }

        function updatePilihanHarga(gIdx, pIdx, val) {
            const num = Math.max(0, Number(val) || 0);
            const p = editorOpsiData[gIdx]?.pilihan[pIdx];
            if (typeof p === 'string') {
                editorOpsiData[gIdx].pilihan[pIdx] = { label: p, tambahan: num };
            } else if (p) {
                p.tambahan = num;
            }
        }

        function bersihkanOpsiUntukSimpan() {
            return editorOpsiData
                .map((g) => {
                    const namaGrup = (g.nama || '').trim();
                    const pilihanBersih = (g.pilihan || [])
                        .map((p) => {
                            if (typeof p === 'string') return { label: p.trim(), tambahan: 0 };
                            return { label: (p.label || '').trim(), tambahan: Math.max(0, Number(p.tambahan) || 0) };
                        })
                        .filter((p) => p.label !== '');
                    return {
                        nama: namaGrup,
                        wajib: Boolean(g.wajib),
                        pilihan: pilihanBersih
                    };
                })
                .filter((g) => g.nama !== '' && g.pilihan.length > 0);
        }

        /* === UPLOAD FOTO & PREVIEW === */
        function updatePreviewDariUrl(url) {
            const clean = (url || '').trim();
            document.getElementById('menu-img-preview').src = clean || PLACEHOLDER_IMG;
        }

        async function uploadFotoMenu(inputEl) {
            const file = inputEl.files && inputEl.files[0];
            if (!file) return;

            const btn = document.getElementById('btn-upload-foto');
            btn.disabled = true;
            btn.textContent = '⏳ Mengunggah foto...';

            const formData = new FormData();
            formData.append('foto_menu', file);

            try {
                const res = await fetch('admin-promo.php', {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if (json.success && json.url) {
                    document.getElementById('menu-image').value = json.url;
                    document.getElementById('menu-img-preview').src = json.url;
                    tampilkanToast('✅ ' + json.message);
                } else {
                    tampilkanToast('⚠️ ' + (json.message || 'Gagal upload foto'));
                }
            } catch (err) {
                tampilkanToast('⚠️ Gagal mengunggah foto ke server.');
            } finally {
                btn.disabled = false;
                btn.textContent = '📸 Pilih Foto dari Perangkat';
                inputEl.value = '';
            }
        }

        /* === UBAH HARGA CEPAT === */
        async function simpanHargaCepat(id, nama) {
            const hargaBaru = Number(document.getElementById('harga-cepat-' + id).value);
            if (!hargaBaru || hargaBaru <= 0) {
                tampilkanToast('⚠️ Harga harus lebih dari 0.');
                return;
            }
            try {
                const res = await fetch('admin-promo.php', {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ target: 'menu', id: id, harga: hargaBaru })
                });
                const json = await res.json();
                tampilkanToast(json.success ? `✅ Harga "${nama}" jadi Rp ${hargaBaru.toLocaleString('id-ID')}` : '⚠️ ' + (json.message || 'Gagal mengubah harga'));
            } catch (err) {
                tampilkanToast('⚠️ Gagal terhubung ke server.');
            }
        }

        function filterAdminMenu() {
            const q = (document.getElementById('search-admin-menu').value || '').toLowerCase().trim();
            document.querySelectorAll('.menu-admin-card').forEach((card) => {
                const nama = card.dataset.nama || '';
                card.style.display = (!q || nama.includes(q)) ? 'flex' : 'none';
            });
        }

        function bukaModalTambah() {
            document.getElementById('menu-modal-title').textContent = '➕ Tambah Menu Baru';
            document.getElementById('menu-id').value = '';
            document.getElementById('menu-nama').value = '';
            document.getElementById('menu-harga').value = '';
            document.getElementById('menu-deskripsi').value = '';
            document.getElementById('menu-image').value = '';
            document.getElementById('menu-img-preview').src = PLACEHOLDER_IMG;
            document.getElementById('menu-tersedia').checked = true;
            editorOpsiData = [];
            renderEditorOpsi();
            document.getElementById('menu-form-overlay').classList.add('show');
        }

        function bukaModalEdit(item) {
            document.getElementById('menu-modal-title').textContent = '✏️ Edit Detail & Opsi Menu';
            document.getElementById('menu-id').value = item.id;
            document.getElementById('menu-nama').value = item.nama || '';
            document.getElementById('menu-harga').value = item.harga || 0;
            document.getElementById('menu-deskripsi').value = item.deskripsi || '';
            document.getElementById('menu-image').value = item.image_url || '';
            document.getElementById('menu-img-preview').src = item.image_url || PLACEHOLDER_IMG;
            document.getElementById('menu-tersedia').checked = (item.tersedia === undefined || item.tersedia === null) ? true : Boolean(item.tersedia);

            let parsedOpsi = [];
            try {
                parsedOpsi = typeof item.opsi === 'string' ? JSON.parse(item.opsi) : (item.opsi || []);
            } catch (e) {
                parsedOpsi = [];
            }
            editorOpsiData = Array.isArray(parsedOpsi) ? JSON.parse(JSON.stringify(parsedOpsi)) : [];
            renderEditorOpsi();

            document.getElementById('menu-form-overlay').classList.add('show');
        }

        function tutupModalMenu() {
            document.getElementById('menu-form-overlay').classList.remove('show');
        }

        async function simpanMenuModal(e) {
            e.preventDefault();
            const id = document.getElementById('menu-id').value;
            const btn = document.getElementById('btn-simpan-menu');
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            const payload = {
                target: 'menu',
                id: id ? Number(id) : undefined,
                nama: document.getElementById('menu-nama').value.trim(),
                harga: Number(document.getElementById('menu-harga').value),
                deskripsi: document.getElementById('menu-deskripsi').value.trim(),
                image_url: document.getElementById('menu-image').value.trim(),
                tersedia: document.getElementById('menu-tersedia').checked,
                opsi: bersihkanOpsiUntukSimpan()
            };

            try {
                const res = await fetch('admin-promo.php', {
                    method: id ? 'PATCH' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                tampilkanToast(json.success ? '✅ ' + json.message : '⚠️ ' + (json.message || 'Gagal menyimpan'));
                if (json.success) {
                    tutupModalMenu();
                    setTimeout(() => window.location.reload(), 650);
                }
            } catch (err) {
                tampilkanToast('⚠️ Gagal terhubung ke server.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Menu';
            }
        }

        function bukaConfirmHapus(nama) {
            return new Promise((resolve) => {
                deleteResolver = resolve;
                document.getElementById('delete-confirm-msg').textContent = `Yakin ingin menghapus menu "${nama}" secara permanen?`;
                document.getElementById('delete-confirm-overlay').classList.add('show');
            });
        }

        function tutupConfirmHapus(hasil) {
            document.getElementById('delete-confirm-overlay').classList.remove('show');
            if (deleteResolver) {
                deleteResolver(hasil);
                deleteResolver = null;
            }
        }

        async function hapusMenu(id, nama) {
            const setuju = await bukaConfirmHapus(nama);
            if (!setuju) return;

            try {
                const res = await fetch('admin-promo.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ target: 'menu', id: id })
                });
                const json = await res.json();
                tampilkanToast(json.success ? '🗑️ ' + json.message : '⚠️ ' + (json.message || 'Gagal menghapus'));
                if (json.success) {
                    setTimeout(() => window.location.reload(), 650);
                }
            } catch (err) {
                tampilkanToast('⚠️ Gagal terhubung ke server.');
            }
        }

        /* === DROPDOWN & SIMPAN PROMO === */
        function toggleGlassSelect(triggerBtn) {
            const wrap = triggerBtn.closest('.glass-select-wrap');
            const isOpen = wrap.classList.contains('open');

            document.querySelectorAll('.glass-select-wrap.open').forEach((el) => {
                el.classList.remove('open');
                el.closest('.promo-day-card').style.zIndex = '';
            });

            if (!isOpen) {
                wrap.classList.add('open');
                wrap.closest('.promo-day-card').style.zIndex = '50';
            }
        }

        function pilihGlassOption(optionEl) {
            const wrap = optionEl.closest('.glass-select-wrap');
            const val = optionEl.dataset.value || '';
            const label = val !== '' ? val : '-- Pilih Menu --';

            wrap.querySelector('.inp-produk').value = val;
            wrap.querySelector('.trigger-label').textContent = label;

            wrap.querySelectorAll('.glass-select-option').forEach((opt) => {
                opt.classList.remove('selected');
                const check = opt.querySelector('span:last-child');
                if (check && check.textContent === '✓') check.remove();
            });

            optionEl.classList.add('selected');
            if (val !== '') {
                const tick = document.createElement('span');
                tick.textContent = '✓';
                optionEl.appendChild(tick);
            }

            wrap.classList.remove('open');
            wrap.closest('.promo-day-card').style.zIndex = '';
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.glass-select-wrap')) {
                document.querySelectorAll('.glass-select-wrap.open').forEach((el) => {
                    el.classList.remove('open');
                    el.closest('.promo-day-card').style.zIndex = '';
                });
            }
        });

        function bukaConfirm() {
            return new Promise((resolve) => {
                confirmResolver = resolve;
                document.getElementById('glass-confirm-overlay').classList.add('show');
            });
        }

        function tutupConfirm(hasil) {
            document.getElementById('glass-confirm-overlay').classList.remove('show');
            if (confirmResolver) {
                confirmResolver(hasil);
                confirmResolver = null;
            }
        }

        async function simpanSemuaPromo(e) {
            e.preventDefault();
            const setuju = await bukaConfirm();
            if (!setuju) return;

            const btn = document.getElementById('btn-submit-promo');
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            const promos = [];
            document.querySelectorAll('.promo-day-card').forEach((card) => {
                promos.push({
                    hari: card.dataset.hari,
                    judul: card.querySelector('.inp-judul').value.trim(),
                    produk: card.querySelector('.inp-produk').value,
                    persen: Number(card.querySelector('.inp-persen').value) || 0,
                    deskripsi: card.querySelector('.inp-deskripsi').value.trim()
                });
            });

            try {
                const res = await fetch('admin-promo.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ target: 'promo', promos })
                });
                const json = await res.json();
                tampilkanToast(json.success ? '✅ ' + json.message : '⚠️ ' + (json.message || 'Gagal menyimpan'));
            } catch (err) {
                tampilkanToast('⚠️ Terjadi kesalahan koneksi ke server.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Semua Perubahan';
            }
        }
    </script>
</body>
</html>