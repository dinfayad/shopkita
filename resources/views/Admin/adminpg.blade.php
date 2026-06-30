<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Barang - ShopKita</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap">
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
    .nav-logo { font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; }
    .nav-logo span { color: #bbb; font-weight: 500; font-size: 13px; margin-left: 8px; }
    .nav-right { display: flex; align-items: center; gap: 18px; }
    .nav-right i { font-size: 20px; color: #ddd; cursor: pointer; }
    .nav-right i:hover { color: #fff; }

    /* BODY */
    .body {
      width: 100%;
      max-width: 640px;
      margin: 0 auto;
      padding: 30px 24px;
      flex: 1;
    }
    .page-title {
      font-size: 19px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 2px;
    }
    .page-subtitle {
      font-size: 13px;
      color: #999;
      margin-bottom: 20px;
    }

    /* FORM CARD */
    .form-card {
      background: #fff;
      border: 1px solid #e4e4e4;
      border-radius: 10px;
      padding: 24px;
    }

    .upload-box {
      width: 100%;
      aspect-ratio: 3 / 1.4;
      max-height: 160px;
      background: #f7f7f7;
      border: 1.5px dashed #ccc;
      border-radius: 8px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      margin-bottom: 20px;
      cursor: pointer;
    }
    .upload-box i { font-size: 28px; color: #aaa; }
    .upload-box span { font-size: 12px; color: #999; }

    .form-group { margin-bottom: 16px; }
    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #444;
      margin-bottom: 6px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      font-family: 'Nunito', sans-serif;
      font-size: 13px;
      color: #333;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      outline: none;
      background: #fff;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: #999;
    }
    .form-group textarea { resize: vertical; min-height: 80px; }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .price-input { position: relative; }
    .price-input span {
      position: absolute;
      left: 12px; top: 50%;
      transform: translateY(-50%);
      font-size: 13px; color: #999;
    }
    .price-input input { padding-left: 34px; }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 22px;
      padding-top: 18px;
      border-top: 1px solid #eee;
    }
    .btn-secondary {
      background: #fff;
      color: #555;
      border: 1px solid #ddd;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      font-size: 13px;
      font-weight: 600;
    }
    .btn-secondary:hover { background: #f5f5f5; }
    .btn-primary {
      display: flex; align-items: center; gap: 6px;
      background: #5a5a5a; color: #fff; border: none;
      padding: 10px 18px; border-radius: 6px; cursor: pointer;
      font-family: 'Nunito', sans-serif; font-size: 13px; font-weight: 600;
    }
    .btn-primary:hover { background: #4a4a4a; }

    /* RESPONSIVE */
    @media (max-width: 600px) {
      .body { padding: 20px 14px; }
      .form-card { padding: 18px; }
      .form-row { grid-template-columns: 1fr; }
      .form-actions { flex-direction: column-reverse; }
      .form-actions button { width: 100%; }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <div style="display:flex; align-items:center;">
      <a href="/" class="nav-logo">ShopKita</a> 
      <h3 style="color:#bbb; font-weight:500; font-size:13px; padding-left: 1cm;">Admin Panel</h3>
    </div>
    <div class="nav-right">
      <span style="color:#eee; font-size:13px;">Hai, {{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" style="background:none; border:none; cursor:pointer; padding:0;">
          <i class="ti ti-logout" title="Keluar"></i>
        </button>
      </form>
    </div>
  </div>

  <!-- BODY -->
  <div class="body">
    <div class="page-title">Tambah Barang</div>
    <div class="page-subtitle">Isi detail barang baru yang ingin ditambahkan ke toko.</div>

    @if (session('status'))
      <div style="background:#eef7ee; color:#2e7d32; border:1px solid #c8e6c9; padding:10px 12px; border-radius:6px; font-size:13px; margin-bottom:16px;">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div style="background:#fdecea; color:#c0392b; border:1px solid #f5c6cb; padding:10px 12px; border-radius:6px; font-size:13px; margin-bottom:16px;">
        {{ $errors->first() }}
      </div>
    @endif

    <div class="form-card">
      <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
        @csrf

        <label class="upload-box" for="image-input" id="upload-box">
          <i class="ti ti-photo-plus" id="upload-icon"></i>
          <span id="upload-text">Klik untuk upload foto barang</span>
          <img id="upload-preview" src="" alt="" style="display:none; max-width:100%; max-height:100%; object-fit:contain; border-radius:6px;">
        </label>
        <input id="image-input" type="file" name="image" accept="image/*" style="display:none;">

        <div class="form-group">
          <label>Nama Barang</label>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Tas Ransel Urban" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Harga</label>
            <div class="price-input">
              <span>Rp</span>
              <input type="text" name="price" value="{{ old('price') }}" placeholder="175.000" required>
            </div>
          </div>
          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stock" value="{{ old('stock') }}" placeholder="0" min="0" required>
          </div>
        </div>

        <div class="form-group">
          <label>Kategori</label>
          <select name="category">
            <option value="Tas">Tas</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Aksesoris">Aksesoris</option>
            <option value="Perabotan">Perabotan</option>
          </select>
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description" placeholder="Tulis deskripsi singkat tentang barang ini...">{{ old('description') }}</textarea>
        </div>

        <div class="form-actions">
          <button type="reset" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary"><i class="ti ti-check"></i> Simpan Barang</button>
        </div>
      </form>
    </div>

    @if ($products->count())
      <div style="margin-top:28px;">
        <div class="page-title" style="font-size:16px;">Barang Tersimpan</div>
        <div class="form-card" style="margin-top:10px; padding:0;">
          @foreach ($products as $product)
            <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 18px; {{ !$loop->last ? 'border-bottom:1px solid #eee;' : '' }}">
              <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:42px; height:42px; border-radius:6px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
                  @else
                    <i class="ti ti-backpack" style="color:#999;"></i>
                  @endif
                </div>
                <div>
                  <div style="font-size:13px; font-weight:600; color:#1a1a1a;">{{ $product->name }}</div>
                  <div style="font-size:12px; color:#999;">{{ $product->category }} • Stok {{ $product->stock }}</div>
                </div>
              </div>
              <div style="display:flex; align-items:center; gap:14px;">
                <div style="font-size:13px; font-weight:600; color:#3a3a3a;">{{ $product->formattedPrice() }}</div>
                <form method="POST" action="{{ route('admin.produk.destroy', $product) }}" onsubmit="return confirm('Hapus {{ $product->name }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" style="background:none; border:none; cursor:pointer; color:#c0392b;">
                    <i class="ti ti-trash"></i>
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>

  <script>
    document.getElementById('image-input').addEventListener('change', function () {
      const icon = document.getElementById('upload-icon');
      const text = document.getElementById('upload-text');
      const preview = document.getElementById('upload-preview');
      const file = this.files && this.files[0];

      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          icon.style.display = 'none';
        };
        reader.readAsDataURL(file);
        text.textContent = file.name;
      }
    });
  </script>

</body>
</html>