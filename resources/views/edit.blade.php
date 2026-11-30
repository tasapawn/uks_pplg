
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('ini.css') }}">
    <title>Edit Data {{ ucfirst($tipe ?? 'kunjungan') }}</title>
</head>
<body>
    @php
        $currentTipe = $tipe ?? 'kunjungan';

        $actionRoute = match ($currentTipe) {
            'siswa' => route('siswas.update', $siswa),
            'obat'  => route('obats.update', $obat),
            default => route('kunjungans.update', $kunjungan),
        };

        $backRoute = match ($currentTipe) {
            'siswa' => route('siswas.index'),
            'obat'  => route('obats.index'),
            default => route('kunjungans.index'),
        };
    @endphp

    <h1>Edit Data {{ ucfirst($currentTipe) }}</h1>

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
        @method('PUT')

        @if ($currentTipe === 'siswa')
           

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $siswa->nama) }}" required>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                @php $jk = old('jenis_kelamin', $siswa->jenis_kelamin); @endphp
                <select name="jenis_kelamin" id="jenis_kelamin" required>
                    <option value="Laki-laki" {{ $jk === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $jk === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" required>

        @elseif ($currentTipe === 'obat')

            <div class="form-group">
                <label for="nama_obat">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $obat->kategori) }}" required>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Obat (Opsional)</label>
                @if (!empty($obat->gambar))
                    <div id="current-image-wrapper" style="margin-bottom: 10px;">
                      <img src="{{ asset('storage/obat/' . $obat->gambar) }}" alt="{{ $obat->nama_obat }}">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" accept="image/*" onchange="previewFotoObat(event)">
                <div id="preview-wrapper" style="display:none; margin-top:10px;">
                    <img id="preview-gambar" src="{{ asset('storage/obat/paracetamol.jpg') }}" alt="Preview Foto Obat Baru">
                </div>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', $obat->stok) }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa"
                    value="{{ old('tanggal_kadaluarsa', optional($obat->tanggal_kadaluarsa)->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="satuan">Satuan</label>
                <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $obat->satuan) }}" required>
            </div>
        @else
            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select name="siswa_id" id="siswa_id" required>
                    @foreach (($siswas ?? []) as $s)
                        <option value="{{ $s->id }}"
                            {{ (string) old('siswa_id', $kunjungan->siswa_id) === (string) $s->id ? 'selected' : '' }}>
                            {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                    value="{{ old('tanggal_kunjungan', optional($kunjungan->tanggal_kunjungan)->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="keluhan">Keluhan</label>
                <input type="text" name="keluhan" id="keluhan" value="{{ old('keluhan', $kunjungan->keluhan) }}" required>
            </div>

            <div class="form-group">
                <label for="obat_id">Obat (Opsional)</label>
                <select name="obat_id" id="obat_id">
                    <option value="">-- Tanpa Obat --</option>
                    @foreach (($obats ?? []) as $o)
                        <option value="{{ $o->id }}"
                            {{ (string) old('obat_id', $kunjungan->obat_id) === (string) $o->id ? 'selected' : '' }}>
                            {{ $o->nama_obat }} (Stok: {{ $o->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah_obat">Jumlah Obat</label>
                <input type="number" name="jumlah_obat" id="jumlah_obat" min="0"
                    value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}">
            </div>


        @endif

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>

    <script>
        function previewFotoObat(event) {
            const file = event.target.files[0];
            const wrapper = document.getElementById('preview-wrapper');
            const img = document.getElementById('preview-gambar');

            if (file) {
                img.src = URL.createObjectURL(file);
                wrapper.style.display = 'block';
            } else {
                wrapper.style.display = 'none';
            }
        }
    </script>
</body>
</html>