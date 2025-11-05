
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil-data-diri.css') }}">

    <title>portfolio</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
    <div class="sidebar-kiri">
        <h1>Portofolio</h1>
        <ul>
            <li><a href="#" onclick="showSection('beranda'); return false;">Beranda</a></li>
            <li><a href="#" onclick="showSection('data-diri'); return false;">Data Diri</a></li>
            <li><a href="#" onclick="showSection('aktivitas'); return false;">Aktivitas</a></li>
            <li><a href="#" onclick="showSection('kontak'); return false;">Kontak</a></li>
        </ul>
    </div>

    <div class="main-content">
        <section id="beranda" class="halaman-section">
            <h1>Selamat Datang di Portofolio Saya</h1>
            <p>Ini adalah halaman beranda portofolio.</p>
        </section>

        <section id="data-diri" class="halaman-section" style="display:none">
            <h2>Data Diri</h2>
            <div class="profil-data-diri flex-center">
                <img src="images/kilua.png" alt="Profil" class="profil-img-medium">
                <div class="profil-nama-medium">Rizky Ramadhan</div>
            </div>
            <div class="flex-center">
                <p>Email: rizkyrama6765@gmail.com</p>
                <p>Umur: 20 tahun</p>
            </div>
        </section>

        <section id="aktivitas" class="halaman-section" style="display:none">
            <h2>Aktivitas</h2>
            <div class="aktivitas-list flex-center">
                <div class="aktivitas flex-center">
                    <img src="images/roblox studio.png" alt="Game">
                    <div class="aktivitas-text">Game Developer</div>
                </div>
                <div class="aktivitas flex-center">
                    <img src="images/uiux.png" alt="Desain">
                    <div class="aktivitas-text">Desain</div>
                </div>
                <div class="aktivitas flex-center">
                    <img src="images/kitab kuning.png" alt="Mengaji">
                    <div class="aktivitas-text">Mengaji</div>
                </div>
                <div class="aktivitas flex-center">
                    <img src="images/kuliah.png" alt="Kuliah">
                    <div class="aktivitas-text">Kuliah</div>
                </div>
            </div>
        </section>

        <section id="kontak" class="halaman-section" style="display:none">
            <h2>Kontak Saya</h2>
            <form id="formKontak" class="flex-center">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
                <span id="namaError" class="error-message"></span>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email Anda" required>
                <span id="emailError" class="error-message"></span>

                <label for="hp">No. HP</label>
                <input type="tel" id="hp" name="hp" placeholder="0812xxxxxxx" required>
                <span id="hpError" class="error-message"></span>

                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" placeholder="Tulis pesan Anda" required></textarea>
                <span id="pesanError" class="error-message"></span>

                <button type="submit">Kirim WhatsApp</button>
            </form>
        </section>
    </div>

    <script src="js/portfolio.js"></script>

</body>
</div> 

