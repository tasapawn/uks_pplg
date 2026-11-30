<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Akun</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('login.css') }}">
</head>
<body>

  <div class="bg-orb orb-1"></div>
  <div class="bg-orb orb-2"></div>

  <main class="auth-card">
    <!-- PANEL KIRI (Terang - #E4EEE6) -->
    <section class="left-panel">
      <!-- Area Ilustrasi Tengah -->
      <div class="illustration-wrapper">
        <div class="organic-blob"></div>
        <div class="floating-dot dot-1"></div>
        <div class="floating-dot dot-2"></div>
        <div class="floating-dot dot-3"></div>

        <div class="custom-artwork">
          <img src="{{ asset('ilustrasi.jpg') }}" alt="Ilustrasi">
        </div>
      </div>

      <!-- Pemisah Gelombang Organis -->
      <svg class="wave-divider" viewBox="0 0 180 700" preserveAspectRatio="none">
        <path d="M0,0 L40,0 C110,160 180,260 165,430 C155,540 95,630 55,700 L0,700 Z" fill="#E4EEE6"/>
      </svg>
    </section>

    <!-- PANEL KANAN (Gelap - #0A3D2E) -->
    <section class="right-panel">
      <!-- Notifikasi Status dari Laravel -->
      @if (session('success'))
        <div class="alert-box success" role="alert">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert-box error" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <!-- FORM LOGIN -->
      <div id="loginView" class="form-container">
        <h1>Login</h1>

        <form id="loginForm" action="{{ route('login.post') }}" method="POST">
          @csrf

          <div class="input-group">
            <label for="loginUsername">Username</label>
            <input
              type="text"
              id="loginUsername"
              name="username"
              value="{{ old('username') }}"
              placeholder="Enter your username"
              required
            >
          </div>

          <div class="input-group">
            <label for="loginPassword">Password</label>
            <input
              type="password"
              id="loginPassword"
              name="password"
              placeholder="Enter your password"
              required
            >
          </div>

          <button type="submit" class="btn-submit">Login</button>

          <p class="switch-prompt">
            Belum punya akun?
            <a href="{{ route('register') }}" class="link-accent">Register Now</a>
          </p>
        </form>
      </div>
    </section>
  </main>

</body>
</html>