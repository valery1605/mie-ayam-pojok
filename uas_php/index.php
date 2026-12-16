<?php
require_once __DIR__ . '/promo-service.php';

date_default_timezone_set('Asia/Jakarta');
$jamSekarang = (int) date('H');
$sedangBuka = ($jamSekarang >= 10 && $jamSekarang < 23);

$allProducts = getAllProducts();
$todayPromo = getTodayPromo();
$featuredProducts = is_array($allProducts) ? array_slice($allProducts, 0, 3) : [];

function formatRupiahHome($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ayam Pojok | Makan Enak, Harga Bersahabat!</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.68), rgba(255, 248, 238, 0.52));
            backdrop-filter: blur(24px) saturate(190%);
            -webkit-backdrop-filter: blur(24px) saturate(190%);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 30px;
            padding: 46px 32px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(56, 24, 12, 0.12), inset 0 1px 2px rgba(255, 255, 255, 1);
            margin-bottom: 34px;
            position: relative;
            overflow: hidden;
        }
        .status-store-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 18px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }
        .status-store-badge.open {
            background: rgba(220, 243, 227, 0.85);
            color: #1e7e34;
        }
        .status-store-badge.closed {
            background: rgba(251, 225, 225, 0.85);
            color: #c0392b;
        }
        .dot-live {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }
        .open .dot-live {
            background: #27ae60;
            box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.22);
        }
        .closed .dot-live {
            background: #c0392b;
        }
        .hero-glass h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 36px;
            color: #261008;
            margin: 0 0 14px 0;
            line-height: 1.25;
        }
        .hero-glass p {
            max-width: 620px;
            margin: 0 auto 26px auto;
            color: #5c483d;
            font-size: 15.5px;
            line-height: 1.65;
        }
        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .hero-actions a {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-secondary-glass {
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.92);
            color: #5c2d1c;
            font-weight: 700;
            font-size: 15px;
            padding: 13px 28px;
            box-shadow: 0 8px 20px rgba(56, 24, 12, 0.08), inset 0 1px 1px rgba(255, 255, 255, 0.95);
        }
        .btn-secondary-glass:hover {
            background: rgba(255, 255, 255, 0.94);
            transform: translateY(-2px);
        }
        @media (max-width: 640px) {
            .hero-glass {
                padding: 32px 20px;
                border-radius: 24px;
            }
            .hero-glass h2 {
                font-size: 27px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Mie Ayam Pojok</h1>
        <nav>
            <a href="index.php" class="active">Home</a>
            <a href="products.php">Menu</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About Us</a>
            <a href="gallery.php">Gallery</a>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero-glass">
            <?php if ($sedangBuka): ?>
                <div class="status-store-badge open">
                    <span class="dot-live"></span>
                    <span>Buka Sekarang • 13.00 – 21.00 WIB</span>
                </div>
            <?php else: ?>
                <div class="status-store-badge closed">
                    <span class="dot-live"></span>
                    <span>Sedang Tutup • Buka Pukul 13.00 WIB</span>
                </div>
            <?php endif; ?>

            <h2>Makan Enak, Harga Bersahabat!</h2>
            <p>
                Lagi pengen makan yang enak? Mie Ayam Pojok punya berbagai pilihan menu mulai dari mie ayam, bakso, sampai mie yamin. Cocok buat makan bareng teman, keluarga, atau mampir pas lagi lapar. Pilih menu favoritmu dan pesan langsung dari sini!
            </p>

            <div class="hero-actions">
                <a href="products.php" class="btn-save">🍽️ Pesan Sekarang</a>
                <a href="gallery.php" class="btn-secondary-glass btn-glass">📸 Lihat Galeri</a>
            </div>
        </section>

        <!-- Banner Promo Hari Ini -->
        <?php if ($todayPromo): ?>
        <div style="max-width: 820px; margin: 0 auto 38px auto; background: #fffdf9; border: 1px solid #ebdccf; padding: 22px; border-radius: 24px; text-align: center;">
            <h3 style="color: #5c2d1c; font-size: 19px; margin: 0 0 6px 0;">
                🔥 <?= htmlspecialchars($todayPromo['judul']) ?> — Diskon <?= htmlspecialchars((string) $todayPromo['persen']) ?>%!
            </h3>
            <p style="color: #5c483d; font-size: 14px; margin: 0 0 14px 0;">
                <?= htmlspecialchars($todayPromo['deskripsi']) ?>
            </p>
            <a href="products.php" class="btn-save" style="text-decoration:none; display:inline-block; padding:9px 22px; font-size:13.5px;">Klaim Promo di Menu →</a>
        </div>
        <?php endif; ?>

        <!-- Menu Favorit dari Database -->
        <?php if (!empty($featuredProducts)): ?>
        <section>
            <div style="text-align: center; margin-bottom: 10px;">
                <h2 style="color: #5c2d1c; font-size: 28px; margin: 0 0 6px 0;">Menu Favorit Pilihan</h2>
                <p style="color: #5c483d; font-size: 14.5px; margin: 0;">Beberapa menu andalan yang paling sering dipesan di Warkop Pojok.</p>
            </div>

            <div class="product-grid">
                <?php foreach ($featuredProducts as $item): ?>
                    <?php
                    $isPromo = $todayPromo && strcasecmp($item['nama'], $todayPromo['produk']) === 0;
                    $finalPrice = $isPromo
                        ? $item['harga'] - (($item['harga'] * $todayPromo['persen']) / 100)
                        : $item['harga'];
                    ?>
                    <div class="product-card" style="display:flex; flex-direction:column; overflow:hidden; padding:0; position:relative;">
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
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
                                <div style="font-weight:800; color:#c04b1e; font-size:17px;">
                                    <?= formatRupiahHome($finalPrice) ?>
                                </div>
                                <a href="products.php" class="btn-save" style="text-decoration:none; padding:8px 18px; font-size:13px;">Pesan</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <button type="button" id="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">↑</button>

    <footer>
        <p>Jl.KH Ilyas RT 017/007 No.02, RT.16/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12940 | WhatsApp: 0813-9859-0142</p>
        <p>&copy; 2026 Warkop Pojok. All Rights Reserved.</p>
    </footer>

    <script>
        window.addEventListener('scroll', () => {
            const btnTop = document.getElementById('btn-back-to-top');
            if (!btnTop) return;
            if (window.scrollY > 280) {
                btnTop.classList.add('show');
            } else {
                btnTop.classList.remove('show');
            }
        });
    </script>
</body>
</html>