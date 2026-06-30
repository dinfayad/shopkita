<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar - ShopKita</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Nunito', sans-serif;
    background: #f0f0f0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* NAVBAR */
  .navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 24px;
    background: #5a5a5a;
  }
  .nav-logo { font-size: 16px; font-weight: 600; color: #fff; }

  /* CONTAINER */
  .login-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
  }

  .login-card {
    background: #fff;
    border: 1px solid #e4e4e4;
    border-radius: 10px;
    width: 100%;
    max-width: 380px;
    padding: 32px 28px;
  }

  .login-icon {
    width: 56px;
    height: 56px;
    background: #4a4a4a;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
  }
  .login-icon i { font-size: 26px; color: #fff; }

  .login-title {
    font-size: 18px;
    font-weight: 700;
    color: #2a2a2a;
    text-align: center;
    margin-bottom: 4px;
  }
  .login-subtitle {
    font-size: 13px;
    color: #999;
    text-align: center;
    margin-bottom: 24px;
  }

  .field { margin-bottom: 16px; }
  .field label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #3a3a3a;
    margin-bottom: 6px;
  }
  .input-box {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f5f5f5;
    border: 1px solid #e4e4e4;
    border-radius: 6px;
    padding: 9px 12px;
  }
  .input-box:focus-within {
    border-color: #8a8a8a;
    background: #fff;
  }
  .input-box i { font-size: 15px; color: #aaa; }
  .input-box input {
    border: none;
    background: transparent;
    outline: none;
    font-family: 'Nunito', sans-serif;
    font-size: 13px;
    color: #2a2a2a;
    width: 100%;
  }
  .input-box input::placeholder { color: #bbb; }

  .hint {
    font-size: 11px;
    color: #aaa;
    margin-top: 5px;
  }

  .terms {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 12px;
    color: #777;
  }
  .terms input { accent-color: #5a5a5a; margin-top: 2px; }
  .terms a {
    color: #5a5a5a;
    font-weight: 600;
    text-decoration: none;
  }
  .terms a:hover { text-decoration: underline; }

  .btn-login {
    width: 100%;
    background: #5a5a5a;
    color: #fff;
    border: none;
    padding: 11px;
    border-radius: 6px;
    font-family: 'Nunito', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
  }
  .btn-login:hover { background: #4a4a4a; }

  .divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
    font-size: 12px;
    color: #bbb;
  }
  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e4e4e4;
  }

  .signup-text {
    text-align: center;
    font-size: 13px;
    color: #777;
  }
  .signup-text a {
    color: #5a5a5a;
    font-weight: 700;
    text-decoration: none;
  }
  .signup-text a:hover { text-decoration: underline; }

  footer {
    background: #5a5a5a;
    text-align: center;
    padding: 16px 24px;
    font-size: 13px;
    color: #ccc;
  }

  @media (max-width: 480px) {
    .login-card { padding: 26px 20px; }
  }
</style>
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <a href="/" style="text-decoration: none"><div class="nav-logo">ShopKita</div></a>
  </div>

  <!-- DAFTAR -->
  <div class="login-wrap">
    <div class="login-card">
      <div class="login-title">Buat Akun Baru</div>
      <div class="login-subtitle">Gabung dan belanja lebih hemat di ShopKita</div>

      @if ($errors->any())
        <div style="background:#fdecea; color:#c0392b; border:1px solid #f5c6cb; padding:10px 12px; border-radius:6px; font-size:13px; margin-bottom:16px;">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('daftar') }}" autocomplete="off">
        @csrf
        <div class="field">
          <label>Nama Lengkap</label>
          <div class="input-box">
            <i class="ti ti-user"></i>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap kamu" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')" required>
          </div>
        </div>

        <div class="field">
          <label>Email</label>
          <div class="input-box">
            <i class="ti ti-mail"></i>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')" required>
          </div>
        </div>

        <div class="field">
          <label>Nomor HP</label>
          <div class="input-box">
            <i class="ti ti-phone"></i>
            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
          </div>
        </div>

        <div class="field">
          <label>Kata Sandi</label>
          <div class="input-box">
            <i class="ti ti-lock"></i>
            <input type="password" name="password" placeholder="••••••••" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')" required>
          </div>
          <div class="hint">Minimal 8 karakter, kombinasi huruf & angka</div>
        </div>

        <div class="field">
          <label>Konfirmasi Kata Sandi</label>
          <div class="input-box">
            <i class="ti ti-lock-check"></i>
            <input type="password" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')" required>
          </div>
        </div>

        <label class="terms">
          <input type="checkbox" name="terms">
          <span>Saya menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> ShopKita</span>
        </label>

        <button type="submit" class="btn-login">Daftar Sekarang</button>
      </form>

      <div class="divider">atau</div>

      <p class="signup-text">Sudah punya akun? <a href="/login">Masuk di sini</a></p>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    &copy; 2026 ShopKita. All rights reserved.
  </footer>

</body>
</html>