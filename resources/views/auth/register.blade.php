<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Siswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('login.css') }}">
</head>
<body>

  <div class="bg-orb orb-1"></div>
  <div class="bg-orb orb-2"></div>

  <main class="auth-card">
    <!-- PANEL KIRI -->
    <section class="left-panel">
      <div class="illustration-wrapper">
        <div class="organic-blob"></div>
        <div class="floating-dot dot-1"></div>
        <div class="floating-dot dot-2"></div>
        <div class="floating-dot dot-3"></div>

        <div class="custom-artwork">
          <img src="{{ asset('ilustrasi.jpg') }}" alt="Ilustrasi">
        </div>
      </div>

      <svg class="wave-divider" viewBox="0 0 180 700" preserveAspectRatio="none">
        <path d="M0,0 L40,0 C110,160 180,260 165,430 C155,540 95,630 55,700 L0,700 Z" fill="#E4EEE6"/>
      </svg>
    </section>

    <!-- PANEL KANAN -->
    <section class="right-panel">
      @if ($errors->any())
        <div class="alert-box error" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="form-container">
        <h1>Daftar Akun</h1>
        <p style="color:#aac;font-size:0.85rem;margin-bottom:1.2rem;">Data kamu akan otomatis terdaftar sebagai siswa.</p>

        <form action="{{ route('register.post') }}" method="POST">
          @csrf

          {{-- DATA AKUN --}}
          <div class="input-group">
            <label for="name">Nama </label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
              placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="input-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
              placeholder="Buat username" required>
          </div>

          <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
              placeholder="Minimal 6 karakter" minlength="6" required>
          </div>

          <div class="input-group">
            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}"
              placeholder="Contoh: X RPL 1" required>
          </div>

          <div class="input-group">
            <label for="jurusan">Jurusan</label>
            <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan') }}"
              placeholder="Contoh: Rekayasa Perangkat Lunak" required>
          </div>

          <div class="input-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required
              style="width:100%;padding:0.65rem 0.9rem;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.07);color:inherit;font-family:inherit;font-size:0.95rem;">
              <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>-- Pilih --</option>
              <option value="Laki-laki"  {{ old('jenis_kelamin') === 'Laki-laki'  ? 'selected' : '' }}>Laki-laki</option>
              <option value="Perempuan"  {{ old('jenis_kelamin') === 'Perempuan'  ? 'selected' : '' }}>Perempuan</option>
            </select>
          </div>

          <div class="input-group">
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
              placeholder="Contoh: 081234567890" maxlength="15" required>
          </div>

          <button type="submit" class="btn-submit">Daftar Sekarang</button>

          <p class="switch-prompt">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="link-accent">Login di sini</a>
          </p>
        </form>
      </div>
    </section>
  </main>

</body>
</html>