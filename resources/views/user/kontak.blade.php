<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kontak Kami - Web Berita</title>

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

    .page-header {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      color: white;
      padding: 80px 0;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .page-header h1 {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .contact-section {
      padding: 80px 0;
      background: #f8f9fa;
    }

    .contact-box {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      padding: 35px;
      transition: 0.3s;
      height: 100%;
    }

    .contact-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
    }

    .contact-box h3 {
      color: #333;
      margin-bottom: 25px;
      font-weight: bold;
      padding-bottom: 15px;
      border-bottom: 2px solid #eee;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-control {
      border: 2px solid #eee;
      border-radius: 10px;
      padding: 12px 15px;
      transition: 0.3s;
      font-size: 0.95rem;
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .btn-submit {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border: none;
      padding: 12px 40px;
      border-radius: 25px;
      font-weight: bold;
      transition: 0.3s;
      width: 100%;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
      color: white;
    }

    .contact-info-box {
      display: flex;
      align-items: flex-start;
      margin-bottom: 25px;
      padding-bottom: 20px;
      border-bottom: 1px solid #eee;
    }

    .contact-info-box:last-child {
      border-bottom: none;
    }

    .contact-info-icon {
      font-size: 1.8rem;
      color: var(--primary-color);
      margin-right: 20px;
      min-width: 40px;
      text-align: center;
    }

    .contact-info-content h4 {
      color: #333;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .contact-info-content p {
      color: #666;
      margin: 0;
      font-size: 0.95rem;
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
        <li class="nav-item">
          <a class="nav-link" href="/beranda">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/tentang">Tentang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/layanan">Layanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="/kontak">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <h1><i class="fas fa-envelope"></i> Kontak Kami</h1>
    <p class="lead">Silakan hubungi kami untuk pertanyaan atau saran Anda</p>
  </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-lg-7">
        <div class="contact-box">
          <h3><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>
          <form>
            <div class="form-group">
              <label class="form-label fw-bold mb-2">Nama Lengkap</label>
              <input type="text" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="form-group">
              <label class="form-label fw-bold mb-2">Email</label>
              <input type="email" class="form-control" placeholder="Masukkan email Anda" required>
            </div>
            <div class="form-group">
              <label class="form-label fw-bold mb-2">Nomor Telepon (Opsional)</label>
              <input type="tel" class="form-control" placeholder="Masukkan nomor telepon">
            </div>
            <div class="form-group">
              <label class="form-label fw-bold mb-2">Subjek</label>
              <input type="text" class="form-control" placeholder="Masukkan subjek pesan" required>
            </div>
            <div class="form-group">
              <label class="form-label fw-bold mb-2">Pesan</label>
              <textarea class="form-control" rows="6" placeholder="Tulis pesan Anda di sini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-submit">
              <i class="fas fa-send"></i> Kirim Pesan
            </button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-5">
        <div class="contact-box">
          <h3><i class="fas fa-address-card"></i> Informasi Kontak</h3>

          <div class="contact-info-box">
            <div class="contact-info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="contact-info-content">
              <h4>Alamat</h4>
              <p>Jl. Contoh No. 123<br>Kota Digital, Indonesia</p>
            </div>
          </div>

          <div class="contact-info-box">
            <div class="contact-info-icon">
              <i class="fas fa-phone"></i>
            </div>
            <div class="contact-info-content">
              <h4>Telepon</h4>
              <p><a href="tel:+6281234567890" style="color: inherit; text-decoration: none;">+62 812 3456 7890</a></p>
            </div>
          </div>

          <div class="contact-info-box">
            <div class="contact-info-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="contact-info-content">
              <h4>Email</h4>
              <p><a href="mailto:info@webberita.com" style="color: inherit; text-decoration: none;">info@webberita.com</a></p>
            </div>
          </div>

          <div class="contact-info-box">
            <div class="contact-info-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="contact-info-content">
              <h4>Jam Kerja</h4>
              <p>Senin - Jumat<br>08:00 - 17:00 WIB</p>
            </div>
          </div>

          <hr style="margin: 25px 0;">

          <h4 style="color: #333; font-weight: bold; margin-bottom: 15px;">Ikuti Kami</h4>
          <div style="display: flex; gap: 15px;">
            <a href="#" style="font-size: 1.8rem; color: var(--primary-color); text-decoration: none;"><i class="fab fa-facebook"></i></a>
            <a href="#" style="font-size: 1.8rem; color: #1DA1F2; text-decoration: none;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="font-size: 1.8rem; color: #E1306C; text-decoration: none;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="font-size: 1.8rem; color: #FF0000; text-decoration: none;"><i class="fab fa-youtube"></i></a>
          </div>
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

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">MyWebsite</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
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

<section class="page-header">
  <div class="container">
    <h1 class="fw-bold">Kontak Kami</h1>
    <p class="lead">Silakan hubungi kami kapan saja</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="contact-box">
          <h3 class="mb-4">Kirim Pesan</h3>
          <form>
            <div class="mb-3">
              <input type="text" class="form-control" placeholder="Nama Anda">
            </div>
            <div class="mb-3">
              <input type="email" class="form-control" placeholder="Email">
            </div>
            <div class="mb-3">
              <textarea class="form-control" rows="5" placeholder="Pesan"></textarea>
            </div>
            <button class="btn btn-primary btn-custom">Kirim Pesan</button>
          </form>
        </div>
      </div>

      <div class="col-md-6">
        <div class="contact-box">
          <h3 class="mb-4">Informasi Kontak</h3>
          <p><strong>Alamat:</strong> Jl. Contoh No. 123</p>
          <p><strong>Email:</strong> info@mywebsite.com</p>
          <p><strong>Telepon:</strong> +62 812 3456 7890</p>
          <p><strong>Jam Kerja:</strong> Senin - Jumat, 08:00 - 17:00</p>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="text-center">
  <div class="container">
    <p class="mb-0">&copy; 2026 MyWebsite. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>