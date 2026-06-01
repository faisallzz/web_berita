<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $article->title }} - Web Berita</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
    }

    .navbar {
      background: rgba(0, 0, 0, 0.9);
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .article-hero {
      position: relative;
      height: 500px;
      overflow: hidden;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .article-hero img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.8;
    }

    .article-hero-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 40px 20px;
      background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
      color: white;
    }

    .article-hero-overlay h1 {
      font-size: 2.5rem;
      font-weight: bold;
      margin: 0;
      line-height: 1.2;
    }

    .article-meta {
      margin-top: 15px;
      font-size: 0.9rem;
      opacity: 0.9;
    }

    .article-meta i {
      margin-right: 5px;
      color: #ffc107;
    }

    .article-content-wrapper {
      background: white;
      padding: 50px 0;
    }

    .article-body {
      font-size: 1.1rem;
      color: #333;
      line-height: 1.8;
    }

    .article-body img {
      max-width: 100%;
      height: auto;
      margin: 20px 0;
      border-radius: 8px;
    }

    .tags-list {
      margin-top: 20px;
      padding-top: 20px;
      border-top: 2px solid #eee;
    }

    .tag-badge {
      display: inline-block;
      background: #e9ecef;
      color: #495057;
      padding: 8px 15px;
      margin: 5px 5px 5px 0;
      border-radius: 20px;
      font-size: 0.85rem;
      text-decoration: none;
      transition: 0.3s;
    }

    .tag-badge:hover {
      background: #667eea;
      color: white;
      text-decoration: none;
    }

    .author-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 30px;
      border-radius: 15px;
      margin-top: 50px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .author-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid white;
      margin-bottom: 20px;
    }

    .author-name {
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .author-contact {
      margin-bottom: 15px;
      font-size: 0.95rem;
    }

    .author-contact i {
      margin-right: 8px;
      width: 20px;
    }

    .author-bio {
      margin-top: 15px;
      font-size: 0.95rem;
      line-height: 1.6;
    }

    .category-badge {
      display: inline-block;
      background: #ffc107;
      color: #333;
      padding: 8px 20px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 500;
      margin-right: 10px;
    }

    .back-link {
      margin-bottom: 30px;
    }

    .back-link a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .back-link a:hover {
      color: #764ba2;
    }

  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">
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
            <a class="nav-link" href="/kontak">Kontak</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Article Hero Section -->
  <div class="article-hero">
    @if($article->image)
      <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid">
    @else
      <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
    @endif
    <div class="article-hero-overlay">
      <h1>{{ $article->title }}</h1>
      <div class="article-meta">
        <span><i class="fas fa-calendar"></i> {{ $article->created_at->format('d F Y') }}</span>
        <span style="margin-left: 20px;"><i class="fas fa-user"></i> {{ $article->user->name }}</span>
      </div>
    </div>
  </div>

  <!-- Back Link -->
  <div class="container mt-4">
    <div class="back-link">
      <a href="/beranda"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>
  </div>

  <!-- Article Content -->
  <div class="article-content-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          
          <!-- Category and Tags -->
          <div style="margin-bottom: 30px;">
            <span class="category-badge">
              <i class="fas fa-tag"></i> {{ $article->category->name }}
            </span>
          </div>

          <!-- Article Body -->
          <div class="article-body">
            {!! nl2br(e($article->content)) !!}
          </div>

          <!-- Tags List -->
          @if($article->tags->count() > 0)
            <div class="tags-list">
              <strong>Label Berita:</strong>
              <div>
                @foreach($article->tags as $tag)
                  <span class="tag-badge">
                    <i class="fas fa-bookmark"></i> {{ $tag->name }}
                  </span>
                @endforeach
              </div>
            </div>
          @endif

          <!-- Author Card -->
          <div class="author-card">
            <div class="row">
              <div class="col-md-4 text-center">
                @if($article->user->profile && $article->user->profile->avatar)
                  <img src="{{ asset('storage/' . $article->user->profile->avatar) }}" alt="{{ $article->user->name }}" class="author-avatar">
                @else
                  <img src="https://via.placeholder.com/120?text={{ urlencode($article->user->name) }}" alt="{{ $article->user->name }}" class="author-avatar">
                @endif
              </div>
              <div class="col-md-8">
                <div class="author-name">{{ $article->user->name }}</div>
                
                @if($article->user->profile)
                  <div class="author-contact">
                    <i class="fas fa-phone"></i>
                    {{ $article->user->profile->phone ?? 'Nomor telepon tidak tersedia' }}
                  </div>
                  
                  @if($article->user->profile->bio)
                    <div class="author-bio">
                      <strong>Biografi:</strong><br>
                      {!! nl2br(e($article->user->profile->bio)) !!}
                    </div>
                  @endif
                @else
                  <div class="author-contact">
                    <i class="fas fa-phone"></i> Profil penulis belum lengkap
                  </div>
                @endif
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
      <p class="mb-0">&copy; 2026 Web Berita. All rights reserved.</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
