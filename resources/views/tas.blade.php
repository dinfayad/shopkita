<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ShopKita</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Nunito', sans-serif;
      background: #f0f0f0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* NAVBAR */
    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 24px;
      background: #5a5a5a;
    }
    .nav-logo,
    .nav-logo:visited,
    .nav-logo:hover,
    .nav-logo:active {
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        text-decoration: none;
    }
    .nav-right { display: flex; align-items: center; gap: 18px; }
    .nav-right i { font-size: 20px; color: #ddd; cursor: pointer; }
    .nav-right i:hover { color: #fff; }

    /* SEARCH */
    .searchbar {
      padding: 10px 24px;
      background: #4a4a4a;
      display: flex;
      align-items: center;
    }
    .searchbar-inner {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #fff;
      border-radius: 6px;
      padding: 7px 14px;
      width: 100%;
      max-width: 500px;
    }
    .searchbar-inner i { font-size: 15px; color: #aaa; }
    .searchbar-inner span { font-size: 13px; color: #bbb; }

    /* BODY */
    .body {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
      padding: 22px 24px;
      flex: 1;
    }
    .section-title {
      font-size: 15px;
      font-weight: 600;
      color: #2a2a2a;
      margin-bottom: 14px;
    }

    /* GRID */
    .grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
    }

    /* CARD */
    .card {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #e4e4e4;
    }
    .card-img {
      background: #d6d6d6;
      width: 100%;
      aspect-ratio: 3 / 2;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-img i { font-size: 36px; color: #888; }
    .card-info { padding: 10px 12px; }
    .card-name {
      font-size: 13px;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .card-price {
      font-size: 13px;
      font-weight: 600;
      color: #3a3a3a;
      margin-bottom: 2px;
    }
    .card-shop { font-size: 11px; color: #aaa; }

    /* FOOTER */
    footer {
      background: #5a5a5a;
      text-align: center;
      padding: 16px 24px;
      font-family: 'Nunito', sans-serif;
      font-size: 13px;
      color: #ccc;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
      .grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 768px) {
      .grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
      .navbar { padding: 12px 16px; }
      .searchbar { padding: 10px 16px; }
      .body { padding: 16px 12px; }
    }
    @media (max-width: 480px) {
      .grid { grid-template-columns: repeat(2, 1fr); gap: 8px; }
      .card-img i { font-size: 28px; }
      .card-info { padding: 8px 10px; }
    }
  </style>
</head>
<body>

  <div class="navbar">
  <div style="display:flex; align-items:center; gap:12px;">

    <a href="/" class="nav-logo">ShopKita</a>

    <button class="nav-btn" style="display:flex; align-items:center; gap:6px; background:#5a5a5a; color:#fff; border:none; padding:6px 12px; border-radius:6px; cursor:pointer;">
      <i class="ti ti-shopping-bag"></i>
      Tas
    </button>

  </div>

  <div class="nav-right">
    <i class="ti ti-search"></i>
    <i class="ti ti-shopping-cart"></i>
    @auth
      @if (auth()->user()->is_admin)
        <a href="/admin" style="text-decoration: none;">
          <button style="display:flex; align-items:center; gap:6px; background:#fff;
          color:#5a5a5a; border:none; padding:6px 14px; border-radius:6px; cursor:pointer;
          font-family:'Nunito', sans-serif; font-size:13px; font-weight:600;">
            <i class="ti ti-settings" style="font-size:15px; color:#5a5a5a;"></i>
            Admin
          </button>
        </a>
      @endif
      <span style="color:#eee; font-size:13px;">Hai, {{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" style="display:flex; align-items:center; gap:6px; background:#fff;
        color:#5a5a5a; border:none; padding:6px 14px; border-radius:6px; cursor:pointer;
        font-family:'Nunito', sans-serif; font-size:13px; font-weight:600;">
          <i class="ti ti-logout" style="font-size:15px; color:#5a5a5a;"></i>
          Keluar
        </button>
      </form>
    @else
      <a href="/login" style="text-decoration: none;">
        <button style="display:flex; align-items:center; gap:6px; background:#fff;
        color:#5a5a5a; border:none; padding:6px 14px; border-radius:6px; cursor:pointer;
        font-family:'Nunito', sans-serif; font-size:13px; font-weight:600;">
          <i class="ti ti-login" style="font-size:15px; color:#5a5a5a;"></i>
          Masuk
        </button>
      </a>
    @endauth
  </div>
</div>

  <!-- SEARCH -->
  <div class="searchbar">
    <form method="GET" action="/tas" class="searchbar-inner" style="max-width:500px;">
      <i class="ti ti-search"></i>
      <input type="text" name="q" value="{{ $query }}" placeholder="Cari produk..." style="border:none; outline:none; background:transparent; font-family:'Nunito', sans-serif; font-size:13px; color:#333; width:100%;">
    </form>
  </div>

  <!-- PRODUK -->
  <div class="body">
    <div class="section-title">Produk untukmu</div>
    <div class="grid">

      @forelse ($products as $product)
        <div class="card">
          <div class="card-img">
            @if ($product->image)
              <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
            @else
              <i class="ti ti-backpack"></i>
            @endif
          </div>
          <div class="card-info">
            <div class="card-name">{{ $product->name }}</div>
            <div class="card-price">{{ $product->formattedPrice() }}</div>
            <div class="card-shop">{{ $product->shop }}</div>
          </div>
        </div>
      @empty
        <p style="color:#999; font-size:13px; grid-column: 1 / -1;">Belum ada tas yang cocok.</p>
      @endforelse

    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    &copy; 2026 ShopKita. All rights reserved.
  </footer>

</body>
</html>