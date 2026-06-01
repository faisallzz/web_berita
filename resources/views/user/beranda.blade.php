<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda - Web Berita</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #667eea;
      --secondary-color: #764ba2;
      --accent-color: #f093fb;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      color: #333;
    }

    /* Navbar Custom */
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

    .navbar-brand i {
      margin-right: 8px;
    }

    .nav-link {
      color: rgba(255,255,255,0.8) !important;
      transition: 0.3s;
      margin: 0 10px;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #fff !important;
      transform: translateY(-2px);
    }

    /* Hero Section */
    .hero-section {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      color: white;
      padding: 100px 0;
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 500px;
      height: 500px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
    }

    .hero-section::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -5%;
      width: 400px;
      height: 400px;
      background: rgba(255,255,255,0.08);
      border-radius: 50%;
    }

    .hero-content {
      position: relative;
      z-index: 1;
      text-align: center;
    }

    .hero-content h1 {
      font-size: 3.5rem;
      font-weight: bold;
      margin-bottom: 20px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
      animation: slideDown 0.8s ease;
    }

    .hero-content p {
      font-size: 1.3rem;
      margin-bottom: 30px;
      opacity: 0.95;
      animation: slideUp 0.8s ease 0.2s both;
    }

    .btn-explore {
      background: white;
      color: var(--primary-color);
      padding: 12px 40px;
      border: none;
      border-radius: 50px;
      font-weight: bold;
      transition: 0.3s;
      animation: slideUp 0.8s ease 0.4s both;
    }

    .btn-explore:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Section Title */
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }

    .section-title h2 {
      font-size: 2.5rem;
      font-weight: bold;
      color: #333;
      margin-bottom: 10px;
    }

    .section-title::after {
      content: '';
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      display: block;
      margin: 15px auto 0;
      border-radius: 2px;
    }

    .section-title p {
      color: #666;
      font-size: 1.1rem;
      margin-top: 15px;
    }

    /* Article Cards */
    .articles-section {
      padding: 80px 0;
      background: #f8f9fa;
    }

    .article-card {
      background: white;
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: 0.4s;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .article-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
    }

    .article-image {
      width: 100%;
      height: 250px;
      overflow: hidden;
      position: relative;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }

    .article-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: 0.4s;
    }

    .article-card:hover .article-image img {
      transform: scale(1.1);
    }

    .article-image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.3);
      opacity: 0;
      transition: 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .article-card:hover .article-image-overlay {
      opacity: 1;
    }

    .article-image-overlay i {
      color: white;
      font-size: 3rem;
    }

    .article-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--accent-color);
      color: white;
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: bold;
    }

    .article-content {
      padding: 25px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    .article-category {
      display: inline-block;
      background: #e9ecef;
      color: var(--primary-color);
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 0.8rem;
      font-weight: bold;
      margin-bottom: 10px;
      width: fit-content;
    }

    .article-title {
      font-size: 1.3rem;
      font-weight: bold;
      color: #333;
      margin-bottom: 10px;
      min-height: 55px;
      transition: 0.3s;
    }

    .article-card:hover .article-title {
      color: var(--primary-color);
    }

    .article-meta {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-top: auto;
      padding-top: 15px;
      border-top: 1px solid #eee;
      font-size: 0.9rem;
      color: #666;
    }

    .article-meta i {
      color: var(--primary-color);
      margin-right: 5px;
      width: 16px;
    }

    .article-author {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .article-author-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--primary-color);
    }

    .article-read-btn {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 20px;
      font-weight: bold;
      transition: 0.3s;
      margin-top: 15px;
      width: 100%;
    }

    .article-read-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
      color: white;
    }

    /* Pagination */
    .pagination {
      justify-content: center;
      margin-top: 50px;
    }

    .page-link {
      color: var(--primary-color);
      border-color: var(--primary-color);
    }

    .page-link:hover {
      background-color: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }

    .page-item.active .page-link {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
    }

    .empty-state i {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 20px;
    }

    .empty-state h3 {
      color: #999;
      margin-bottom: 10px;
    }

    /* Footer */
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

    /* Responsive */
    @media (max-width: 768px) {
      .hero-section {
        padding: 60px 0;
      }

      .hero-content h1 {
        font-size: 2.5rem;
      }

      .hero-content p {
        font-size: 1rem;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .navbar-brand {
        font-size: 1.2rem;
      }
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
            <a class="nav-link active" href="/beranda">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/tentang">Tentang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/layanan">Layanan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/kontak">Kontak</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1>Temukan Berita Terkini</h1>
        <p>Dapatkan informasi terbaru dan terpercaya setiap hari</p>
        <button class="btn btn-explore" onclick="document.querySelector('#articles').scrollIntoView({behavior: 'smooth'})">
          <i class="fas fa-arrow-down"></i> Jelajahi Sekarang
        </button>
      </div>
    </div>
  </section>

  <!-- Articles Section -->
  <section class="articles-section" id="articles">
    <div class="container">
      <div class="section-title">
        <h2>Artikel Terbaru</h2>
        <p>Koleksi berita dan artikel menarik dari berbagai kategori</p>
      </div>

      @if($articles->count() > 0)
        <div class="row g-4">
          @foreach($articles as $article)
            <div class="col-md-6 col-lg-4">
              <div class="article-card">
                <div class="article-image">
                  @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                  @else
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                      <i class="fas fa-image" style="font-size: 4rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                  @endif
                  <div class="article-image-overlay">
                    <i class="fas fa-arrow-right"></i>
                  </div>
                  <span class="article-badge">{{ $article->category->name }}</span>
                </div>

                <div class="article-content">
                  <span class="article-category">{{ $article->category->name }}</span>
                  
                  <h3 class="article-title">{{ Str::limit($article->title, 60) }}</h3>
                  
                  <div class="article-meta">
                    <span><i class="fas fa-calendar-alt"></i> {{ $article->created_at->format('d M Y') }}</span>
                    <div class="article-author">
                      @if($article->user->profile && $article->user->profile->avatar)
                        <img src="{{ asset('storage/' . $article->user->profile->avatar) }}" alt="{{ $article->user->name }}" class="article-author-avatar">
                      @else
                        <i class="fas fa-user-circle" style="color: #667eea; font-size: 1.2rem;"></i>
                      @endif
                      <span>{{ Str::limit($article->user->name, 15) }}</span>
                    </div>
                  </div>

                  <a href="{{ route('berita.detail', $article->slug) }}" class="article-read-btn">
                    <i class="fas fa-book"></i> Baca Selengkapnya
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Pagination -->
        <nav>
          {{ $articles->links('pagination::bootstrap-5') }}
        </nav>
      @else
        <div class="empty-state">
          <i class="fas fa-inbox"></i>
          <h3>Tidak Ada Artikel</h3>
          <p>Belum ada artikel yang dipublikasikan. Cek kembali nanti!</p>
        </div>
      @endif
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