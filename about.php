<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ayam Pojok | About Us</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.70), rgba(255, 248, 238, 0.54));
            backdrop-filter: blur(24px) saturate(190%);
            -webkit-backdrop-filter: blur(24px) saturate(190%);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 28px;
            padding: 38px 30px;
            text-align: center;
            box-shadow: 0 18px 44px rgba(56, 24, 12, 0.11), inset 0 1px 2px rgba(255, 255, 255, 1);
            margin-bottom: 30px;
        }
        .about-hero h2 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #261008;
            font-size: 32px;
            margin: 0 0 12px 0;
        }
        .about-hero p {
            max-width: 680px;
            margin: 0 auto;
            color: #5c483d;
            font-size: 15px;
            line-height: 1.7;
        }
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
            margin-bottom: 32px;
        }
        .about-glass-card {
            background: rgba(255, 255, 255, 0.58);
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 12px 32px rgba(56, 24, 12, 0.08), inset 0 1px 1px rgba(255, 255, 255, 0.92);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .about-glass-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.76);
        }
        .about-glass-card .card-icon {
            font-size: 34px;
            display: block;
            margin-bottom: 12px;
        }
        .about-glass-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #261008;
            font-size: 20px;
            margin: 0 0 8px 0;
        }
        .about-glass-card p {
            color: #5c483d;
            font-size: 14px;
            line-height: 1.65;
            margin: 0;
        }
        .facility-strip {
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 24px;
            padding: 26px 28px;
            box-shadow: 0 12px 30px rgba(56, 24, 12, 0.08);
            text-align: center;
        }
        .facility-pills {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }
        .facility-pill {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.95);
            color: #5c2d1c;
            font-size: 13.5px;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(56, 24, 12, 0.06);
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
            <a href="about.php" class="active">About Us</a>
            <a href="gallery.php">Gallery</a>
        </nav>
    </header>

    <main>
        <section class="about-hero">
            <h2>Tentang Mie Ayam Pojok</h2>
            <p>
                Berawal dari sudut sederhana di kawasan Karet Kuningan, Jakarta Selatan, <strong>Mie Ayam Pojok</strong> hadir sebagai ruang singgah yang hangat bagi mahasiswa, pekerja kantoran, maupun warga sekitar untuk melepas penat sambil menikmati kopi dan sajian rumahan.
            </p>
        </section>

        <section class="about-grid">
            <div class="about-glass-card">
                <span class="card-icon">🍜</span>
                <h3>Pilihan Menu Beragam </h3>
                <p>Berbagai pilihan menu tersedia, mulai dari mie ayam, bakso, hingga mie yamin. Tinggal pilih sesuai selera dan nikmati menu favoritmu.</p>
            </div>
            <div class="about-glass-card">
                <span class="card-icon">🥣</span>
                <h3>Disajikan Hangat</h3>
                <p>Setiap menu disajikan saat dipesan agar tetap hangat dan nikmat. Cocok untuk makan siang, makan malam, atau saat lagi ingin makan enak.</p>
            </div>
            <div class="about-glass-card">
                <span class="card-icon">📱</span>
                <h3>Pesan dengan Mudah</h3>
                <p>Nggak perlu bingung memilih menu. Lihat daftar makanan dan pesan langsung melalui website dengan praktis.</p>
            </div>
        </section>

        <section class="facility-strip">
            <h3 style="font-family:'Playfair Display',serif; color:#261008; font-size:22px; margin:0 0 6px 0;">Fasilitas &amp; Kenyamanan</h3>
            <p style="color:#5c483d; font-size:14px; margin:0;">Buka setiap hari pukul <strong>13.00 – 21.00 WIB</strong> dengan fasilitas pendukung nongkrong:</p>
            <div class="facility-pills">
                <span class="facility-pill"> ⁠🍽️ Makan di Tempat</span>
                <span class="facility-pill">🛍️ Bisa Takeaway</span>
                <span class="facility-pill">🪑 Area Tempat Duduk</span>
                <span class="facility-pill">📱 Pemesanan Online</span>
            </div>
            <div style="margin-top: 24px;">
                <a href="products.php" class="btn-save" style="text-decoration:none; display:inline-block;">Lihat Daftar Menu →</a>
            </div>
        </section>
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