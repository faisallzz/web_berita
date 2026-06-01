<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami - Web Berita</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
          --primary-color: #667eea;
          --secondary-color: #764ba2;
          --accent-color: #f093fb;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white !important;
            letter-spacing: 1px;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: 0.3s;
            margin: 0 10px;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        .service-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .service-header h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .services-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .service-card {
            border: none;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: 0.4s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .service-icon {
            font-size: 3.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .service-card:hover .service-icon {
            color: var(--secondary-color);
            transform: scale(1.1);
        }

        .service-card h4 {
            color: #333;
            margin-bottom: 15px;
            font-weight: bold;
            min-height: 55px;
        }

        .service-card p {
            color: #666;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .btn-service {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s;
            align-self: center;
        }

        .btn-service:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .section-title {
            text-align: center;
            margin: 40px 0;
            position: relative;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        footer {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 50px 0 20px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h5 {
            font-weight: bold;
            margin-bottom: 15px;
            color: #fff;
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
            margin-bottom: 10px;
            display: block;
            font-size: 0.95rem;
        }

        .footer-section a:hover {
            color: var(--accent-color);
            transform: translateX(5px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.6);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="fas fa-newspaper"></i> Web Berita
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link active" href="/layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<section class="service-header">
    <div class="container">
        <h1><i class="fas fa-cogs"></i> Layanan Kami</h1>
        <p class="lead">Solusi terbaik untuk kebutuhan informasi digital Anda</p>
    </div>
</section>

<!-- Services -->
<section class="services-section">
    <div class="container">
        <div class="section-title">
            <h2>Layanan Yang Kami Sediakan</h2>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h4>Berita Terkini</h4>
                    <p>
                        Dapatkan berita-berita terkini dari berbagai kategori 
                        dengan update real-time setiap hari.
                    </p>
                    <a href="/beranda" class="btn btn-service">Jelajahi</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h4>Kategori Lengkap</h4>
                    <p>
                        Pilih kategori favorit Anda dari berbagai topik menarik 
                        yang kami sediakan setiap hari.
                    </p>
                    <a href="/beranda" class="btn btn-service">Lihat Kategori</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Pencarian Mudah</h4>
                    <p>
                        Cari artikel yang Anda inginkan dengan fitur pencarian 
                        yang cepat dan akurat.
                    </p>
                    <a href="/beranda" class="btn btn-service">Cari Artikel</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bookmark"></i>
                    </div>
                    <h4>Tag Terorganisir</h4>
                    <p>
                        Temukan artikel dengan tag yang relevan untuk memudahkan 
                        navigasi dan penelusuran topik.
                    </p>
                    <a href="/beranda" class="btn btn-service">Lihat Tag</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h4>Profil Penulis</h4>
                    <p>
                        Ketahui lebih lanjut tentang penulis artikel melalui profil 
                        lengkap mereka di setiap artikel.
                    </p>
                    <a href="/beranda" class="btn btn-service">Lihat Penulis</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Akses Mobile</h4>
                    <p>
                        Nikmati pengalaman membaca yang optimal di semua perangkat, 
                        dari smartphone hingga desktop.
                    </p>
                    <a href="/beranda" class="btn btn-service">Akses Sekarang</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h5><i class="fas fa-newspaper"></i> Web Berita</h5>
          <p>Platform informasi terpercaya untuk berita dan artikel berkualitas tinggi dari berbagai kategori menarik.</p>
        </div>
        <div class="footer-section">
          <h5>Navigasi</h5>
          <a href="/beranda">Beranda</a>
          <a href="/tentang">Tentang Kami</a>
          <a href="/layanan">Layanan</a>
          <a href="/kontak">Hubungi Kami</a>
        </div>
        <div class="footer-section">
          <h5>Kategori</h5>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Teknologi</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Bisnis</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Olahraga</a>
          <a href="#"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Hiburan</a>
        </div>
        <div class="footer-section">
          <h5>Ikuti Kami</h5>
          <div style="display: flex; gap: 15px; margin-top: 15px;">
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-facebook"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="font-size: 1.5rem; color: rgba(255,255,255,0.7); display: inline-block;"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Web Berita. Semua hak dilindungi. | Dibuat dengan <i class="fas fa-heart" style="color: #f093fb;"></i> untuk Anda</p>
      </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">MyWebsite</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="{{url('/beranda')}}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="{{url('/tentang')}}">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{url('/layanan')}}">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="{{url('/kontak')}}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<section class="service-header">
    <div class="container">
        <h1 class="fw-bold">Layanan Kami</h1>
        <p class="lead">Solusi terbaik untuk kebutuhan digital Anda</p>
    </div>
</section>

<!-- Services -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🌐</div>
                    <h4>Web Design</h4>
                    <p>
                        Membuat desain website modern, menarik, dan responsif 
                        sesuai kebutuhan bisnis Anda.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">💻</div>
                    <h4>Web Development</h4>
                    <p>
                        Pengembangan website profesional dengan performa cepat
                        dan tampilan yang elegan.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">📈</div>
                    <h4>SEO Optimization</h4>
                    <p>
                        Meningkatkan peringkat website Anda di mesin pencari
                        agar lebih mudah ditemukan.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🛒</div>
                    <h4>E-Commerce</h4>
                    <p>
                        Pembuatan toko online profesional untuk membantu
                        penjualan produk secara digital.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">📱</div>
                    <h4>Mobile Friendly</h4>
                    <p>
                        Semua website dirancang agar optimal di smartphone,
                        tablet, maupun desktop.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🔒</div>
                    <h4>Maintenance</h4>
                    <p>
                        Perawatan dan update website secara berkala untuk
                        menjaga keamanan dan performa.
                    </p>
                    <a href="#" class="btn btn-primary btn-custom">Detail</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="text-center">
    <div class="container">
        <p class="mb-0">&copy; 2026 MyWebsite. All Rights Reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>