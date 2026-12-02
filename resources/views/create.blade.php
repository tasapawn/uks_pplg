<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('ini.css') }}">
    <title>Tambah Data {{ ucfirst($tipe ?? 'kunjungan') }}</title>
</head>
<body>
    @php
        $currentTipe = $tipe ?? 'kunjungan';

        $actionRoute = match ($currentTipe) {
            'siswa' => route('siswas.store'),
            'obat'  => route('obats.store'),
            default => route('kunjungans.store'),
        };

        $backRoute = match ($currentTipe) {
            'siswa' => route('siswas.index'),
            'obat'  => route('obats.index'),
            default => route('kunjungans.index'),
        };
    @endphp

    <h1>Tambah Data {{ ucfirst($currentTipe) }}</h1>

    <div class="form-group">
        <a href="{{ $backRoute }}" class="btn">Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $actionRoute }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($currentTipe === 'siswa')
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI RPL 1" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: PPLG / RPL" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" maxlength="15" placeholder="Contoh: 081234567890" required>
            </div>

        @elseif ($currentTipe === 'obat')
            <div class="form-group">
                <label for="nama_obat">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat') }}" required>
            </div>

            @include('partials.obat-photo-picker', ['daftarFotoObat' => $daftarFotoObat ?? []])

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', 0) }}" required>
            </div>

            <div class="form-group">
                <label for="satuan">Satuan</label>
                <input type="text" name="satuan" id="satuan" value="{{ old('satuan') }}" placeholder="Contoh: Tablet, Sirup, Strip" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" required>
            </div>

        @else
            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select name="siswa_id" id="siswa_id" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach (($siswas ?? []) as $siswa)
                        <option value="{{ $siswa->id }}" {{ (string) old('siswa_id') === (string) $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }} - {{ $siswa->jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                    value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="keluhan">Keluhan</label>
                <input type="text" name="keluhan" id="keluhan" value="{{ old('keluhan') }}" required>
            </div>

            <div class="form-group">
                <label for="obat_id">Obat (Opsional)</label>
                <select name="obat_id" id="obat_id">
                    <option value="">-- Tanpa Obat --</option>
                    @foreach (($obats ?? []) as $obat)
                        <option value="{{ $obat->id }}" {{ (string) old('obat_id') === (string) $obat->id ? 'selected' : '' }}>
                            {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah_obat">Jumlah Obat</label>
                <input type="number" name="jumlah_obat" id="jumlah_obat" min="0" value="{{ old('jumlah_obat', 0) }}">
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</body>
</html>
