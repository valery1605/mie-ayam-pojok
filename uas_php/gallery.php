<?php
require_once __DIR__ . '/promo-service.php';
$products = getAllProducts();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Mie Ayam Pojok | Gallery</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-hero {
            text-align: center;
            margin-bottom: 35px;
        }
        .page-hero h2 {
            color: #5c2d1c;
            font-size: 30px;
            margin-bottom: 8px;
        }
        .page-hero p {
            color: #5c483d;
            font-size: 15px;
        }
        .gallery-card {
            cursor: pointer;
        }
        .gallery-img-wrap {
            overflow: hidden;
            height: 225px;
            position: relative;
        }
        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .gallery-zoom-badge {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(34, 14, 7, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #fff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            opacity: 0;
            transform: translateY(6px);
            transition: all 0.25s ease;
        }
        .gallery-card:hover .gallery-zoom-badge {
            opacity: 1;
            transform: translateY(0);
        }
        #gallery-loader {
            text-align: center;
            padding: 55px 20px;
        }
        #gallery-loader .camera-icon {
            font-size: 62px;
            display: inline-block;
            animation: spinSlowUtensils 1.4s infinite ease-in-out;
        }
        #gallery-loader p {
            color: #5c2d1c;
            font-weight: 700;
            font-size: 16px;
            margin-top: 14px;
        }

        /* Lightbox Modal */
        .lightbox-overlay {
            position: fixed;
            inset: 0;
            background: rgba(24, 11, 5, 0.65);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1100;
            padding: 20px;
        }
        .lightbox-box {
            max-width: 640px;
            width: 100%;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(26px) saturate(200%);
            -webkit-backdrop-filter: blur(26px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.35);
            position: relative;
            animation: zoomLightbox 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes zoomLightbox {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        .lightbox-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 38px !important;
            height: 38px !important;
            background: rgba(255, 255, 255, 0.82) !important;
            border: 1px solid rgba(255, 255, 255, 0.95) !important;
            color: #5c2d1c;
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <header>
        <h1>Mie Ayam Pojok</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Menu</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About Us</a>
            <a href="gallery.php" class="active">Gallery</a>
        </nav>
    </header>

    <main>
        <div class="page-hero">
            <h2>Galeri Warkop Pojok</h2>
            <p>Klik foto menu untuk melihat tampilan lebih besar.</p>
        </div>

        <div id="gallery-loader">
            <div class="camera-icon">📸</div>
            <p>Sedang memuat galeri...</p>
        </div>

        <div id="gallery-grid-container" class="product-grid" style="display: none;">
            <?php if (empty($products)): ?>
                <p style="text-align:center; color:#c0392b; grid-column: 1/-1; font-weight:bold;">Belum ada data galeri yang tersedia.</p>
            <?php else: ?>
                <?php foreach ($products as $item): ?>
                    <?php
                    $imgSrc = $item['image_url'] ?: 'https://via.placeholder.com/600x400?text=Warkop+Pojok';
                    $nama = $item['nama'] ?? 'Menu Warkop Pojok';
                    $desk = $item['deskripsi'] ?: 'Sajian spesial Warkop Pojok untuk menemani waktu santai.';
                    ?>
                    <div class="product-card gallery-card"
                         onclick="bukaLightbox(<?= htmlspecialchars(json_encode($imgSrc), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($nama), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($desk), ENT_QUOTES) ?>)"
                         style="display:flex; flex-direction:column; overflow:hidden; padding:0; position:relative;">
                        <div class="gallery-img-wrap">
                            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($nama) ?>" class="gallery-img" loading="lazy">
                            <span class="gallery-zoom-badge">🔍 Perbesar</span>
                        </div>
                        <div style="padding: 20px; display:flex; flex-direction:column; flex:1;">
                            <h3 style="color:#261008; margin:0 0 8px 0; font-size:19px;"><?= htmlspecialchars($nama) ?></h3>
                            <p style="color:#5c483d; font-size:13.5px; line-height:1.55; margin:0; flex:1;"><?= htmlspecialchars($desk) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Lightbox Modal -->
    <div class="lightbox-overlay" id="lightbox-overlay" onclick="if(event.target===this) tutupLightbox()">
        <div class="lightbox-box">
            <button type="button" class="lightbox-close" onclick="tutupLightbox()" aria-label="Tutup">&times;</button>
            <img id="lightbox-img" src="" alt="" style="width:100%; max-height:420px; object-fit:cover; display:block;">
            <div style="padding: 22px 24px;">
                <h3 id="lightbox-title" style="font-family:'Playfair Display',serif; color:#261008; margin:0 0 8px 0; font-size:22px;"></h3>
                <p id="lightbox-desc" style="color:#5c483d; font-size:14px; line-height:1.6; margin:0;"></p>
            </div>
        </div>
    </div>

    <button type="button" id="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">↑</button>

    <footer>
        <p>Jl.KH Ilyas RT 017/007 No.02, RT.16/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12940 | WhatsApp: 0813-9859-0142</p>
        <p>&copy; 2026 Warkop Pojok. All Rights Reserved.</p>
    </footer>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const loader = document.getElementById('gallery-loader');
                const grid = document.getElementById('gallery-grid-container');
                if (loader) loader.style.display = 'none';
                if (grid) grid.style.display = 'grid';
            }, 1500);
        });

        window.addEventListener('scroll', () => {
            const btnTop = document.getElementById('btn-back-to-top');
            if (!btnTop) return;
            if (window.scrollY > 280) {
                btnTop.classList.add('show');
            } else {
                btnTop.classList.remove('show');
            }
        });

        function bukaLightbox(src, title, desc) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-title').textContent = title;
            document.getElementById('lightbox-desc').textContent = desc;
            document.getElementById('lightbox-overlay').style.display = 'flex';
        }

        function tutupLightbox() {
            document.getElementById('lightbox-overlay').style.display = 'none';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupLightbox();
        });
    </script>

</body>
</html>