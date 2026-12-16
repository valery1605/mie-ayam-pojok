<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Ayam Pojok | Contact</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .contact-header h2 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #261008;
            font-size: 32px;
            margin: 0 0 8px 0;
        }
        .contact-header p {
            color: #5c483d;
            font-size: 15px;
            margin: 0;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }
        .contact-glass-card {
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 14px 36px rgba(56, 24, 12, 0.09), inset 0 1px 1px rgba(255, 255, 255, 0.95);
        }
        .contact-glass-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #261008;
            font-size: 21px;
            margin: 0 0 16px 0;
        }
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            margin-bottom: 12px;
        }
        .info-item .ico {
            font-size: 20px;
            line-height: 1.3;
        }
        .info-item strong {
            display: block;
            color: #5c2d1c;
            font-size: 13.5px;
            margin-bottom: 2px;
        }
        .info-item span {
            color: #4a3529;
            font-size: 13.5px;
            line-height: 1.5;
        }
        .copy-mini-btn {
            margin-top: 6px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(92, 45, 28, 0.25);
            color: #5c2d1c;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 12px;
            cursor: pointer;
        }
        .copy-mini-btn:hover {
            background: #5c2d1c;
            color: #fff;
        }
        .contact-textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            background: rgba(255, 255, 255, 0.68);
            font-family: inherit;
            font-size: 14px;
            color: #2b1810;
            resize: vertical;
            min-height: 105px;
            box-shadow: inset 0 2px 5px rgba(56, 24, 12, 0.05);
        }
        .contact-textarea:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.94);
            border-color: #5c2d1c;
        }
        .map-glass-wrap {
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 26px;
            padding: 16px;
            box-shadow: 0 14px 36px rgba(56, 24, 12, 0.09);
            overflow: hidden;
        }
        .map-glass-wrap iframe {
            width: 100%;
            height: 300px;
            border: 0;
            border-radius: 18px;
            display: block;
        }

        /* Glass Toast */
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
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
            opacity: 0;
            transform: translateY(-14px) scale(0.95);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #glass-toast.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>
</head>
<body>

    <div id="glass-toast">
        <span id="glass-toast-text">Tersalin!</span>
    </div>

    <header>
        <h1>Mie Ayam Pojok</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Menu</a>
            <a href="contact.php" class="active">Contact</a>
            <a href="about.php">About Us</a>
            <a href="gallery.php">Gallery</a>
        </nav>
    </header>

    <main>
        <div class="contact-header">
            <h2>Hubungi &amp; Kunjungi Kami</h2>
            <p>Punya pertanyaan, kritik, atau saran menu baru? Jangan ragu untuk menghubungi kami.</p>
        </div>

        <div class="contact-grid">
            <!-- Informasi Kontak & Alamat -->
            <div class="contact-glass-card">
                <h3>📍 Informasi Lokasi</h3>

                <div class="info-item">
                    <span class="ico">🏠</span>
                    <div>
                        <strong>Alamat Mie Ayam Pojok</strong>
                        <span id="text-alamat">Jl. Anggrek 3, RT.9/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12940</span>
                        <br>
                        <button type="button" class="copy-mini-btn" onclick="salinTeks('text-alamat', '📋 Alamat berhasil disalin!')">Salin Alamat</button>
                    </div>
                </div>

                <div class="info-item">
                    <span class="ico">📞</span>
                    <div>
                        <strong>Telepon / WhatsApp</strong>
                        <span id="text-telp">0852-9088-1804</span>
                        <br>
                        <button type="button" class="copy-mini-btn" onclick="salinTeks('text-telp', '📋 Nomor berhasil disalin!')">Salin Nomor</button>
                    </div>
                </div>

                <div class="info-item" style="margin-bottom:0;">
                    <span class="ico">🕒</span>
                    <div>
                        <strong>Jam Operasional</strong>
                        <span>Senin - Sabtu • 13.00 – 21.00 WIB</span>
                    </div>
                </div>
            </div>

            <!-- Form Kritik & Saran -->
            <div class="contact-glass-card">
                <h3>✉️ Kirim Pesan / Saran</h3>
                <form onsubmit="kirimSaran(event)">
                    <div class="form-group">
                        <label for="sender-name">Nama Kamu</label>
                        <input type="text" id="sender-name" placeholder="Contoh: Rina" required>
                    </div>
                    <div class="form-group">
                        <label for="sender-msg">Pesan atau Saran Menu</label>
                        <textarea id="sender-msg" class="contact-textarea" placeholder="Tulis masukan atau request menu favoritmu di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn-save" style="width:100%; margin-top:4px;">Kirim Pesan</button>
                </form>
            </div>
        </div>

        <!-- Peta Lokasi -->
        <div class="map-glass-wrap">
            <iframe
                title="Peta Lokasi Mie Ayam Pojok Karet Kuningan"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="//maps.google.com/maps?q=RT.16%2FRW.7%2C%20Kuningan%2C%20Karet%20Kuningan%2C%20Kecamatan%20Setiabudi%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012940&t=&z=17&ie=UTF8&iwloc=&output=embed">
            </iframe>
        </div>
    </main>

    <button type="button" id="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">↑</button>

    <footer>
        <p>RT.16/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12940 | WhatsApp: 0852-9088-1804</p>
        <p>&copy; 2026 Mie Ayam Pojok. All Rights Reserved.</p>
    </footer>

    <script>
        let toastTimer = null;

        function tampilkanToast(pesan) {
            const toast = document.getElementById('glass-toast');
            const textEl = document.getElementById('glass-toast-text');
            if (!toast || !textEl) return;
            textEl.textContent = pesan;
            toast.classList.add('show');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2300);
        }

        function salinTeks(elementId, pesanToast) {
            const teks = document.getElementById(elementId)?.textContent?.trim() || '';
            if (!teks) return;
            navigator.clipboard.writeText(teks).then(() => tampilkanToast(pesanToast));
        }

        function kirimSaran(e) {
            e.preventDefault();
            const nama = document.getElementById('sender-name').value.trim();
            document.getElementById('sender-name').value = '';
            document.getElementById('sender-msg').value = '';
            tampilkanToast(`✨ Terima kasih ${nama}, pesanmu sudah terkirim!`);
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
    </script>
</body>
</html>