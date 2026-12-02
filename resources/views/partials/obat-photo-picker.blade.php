@php
    $selectedPilihan = old('gambar_pilihan');
    if ($selectedPilihan === null && isset($obat) && !empty($obat->gambar)) {
        $base = basename(str_replace('\\', '/', $obat->gambar));
        if (in_array($base, $daftarFotoObat ?? [], true)) {
            $selectedPilihan = $base;
        }
    }
    $selectedPilihan = $selectedPilihan ?? '';
@endphp

<div class="form-group">
    <label for="gambar">Foto Obat</label>

    @if (isset($obat) && $obat->gambar_url)
        <div id="current-image-wrapper" style="margin-bottom: 10px;">
            <p class="obat-gallery-label">Foto saat ini:</p>
            <img src="{{ $obat->gambar_url }}" alt="{{ $obat->nama_obat }}" class="preview-img" onerror="this.parentElement.style.display='none'">
        </div>
    @endif

    @if (!empty($daftarFotoObat))
        <p class="obat-gallery-label">Pilih salah satu foto dari folder <code>public/obat</code>:</p>
        <input type="hidden" name="gambar_pilihan" id="gambar_pilihan" value="{{ $selectedPilihan }}">
        <div class="obat-gallery" id="obatGallery">
            @foreach ($daftarFotoObat as $foto)
                @php
                    $fotoUrl = asset('obat/' . rawurlencode($foto));
                    $label = pathinfo($foto, PATHINFO_FILENAME);
                @endphp
                <button type="button"
                        class="obat-choice {{ $selectedPilihan === $foto ? 'selected' : '' }}"
                        data-foto="{{ $foto }}"
                        data-url="{{ $fotoUrl }}"
                        onclick="pilihFotoObat(this)"
                        title="{{ $foto }}">
                    <img src="{{ $fotoUrl }}" alt="{{ $label }}" loading="lazy">
                    <span>{{ $label }}</span>
                </button>
            @endforeach
        </div>
    @endif

    <p class="obat-gallery-label">Atau upload foto baru dari perangkat (Opsional):</p>
    <input type="file" name="gambar" id="gambar" accept="image/*" onchange="previewFotoObat(event)">

    <div id="preview-wrapper" style="{{ $selectedPilihan ? 'display:block;' : 'display:none;' }} margin-top:10px;">
        <p class="obat-gallery-label">Preview foto terpilih:</p>
        <img id="preview-gambar"
             class="preview-img"
             src="{{ $selectedPilihan ? asset('obat/' . rawurlencode($selectedPilihan)) : '' }}"
             alt="Preview Foto Obat">
    </div>
</div>

<script>
    function pilihFotoObat(button) {
        const foto = button.dataset.foto;
        const url = button.dataset.url;
        const hiddenInput = document.getElementById('gambar_pilihan');
        const fileInput = document.getElementById('gambar');
        const wrapper = document.getElementById('preview-wrapper');
        const img = document.getElementById('preview-gambar');

        if (hiddenInput.value === foto) {
            hiddenInput.value = '';
            button.classList.remove('selected');
            img.removeAttribute('src');
            wrapper.style.display = 'none';
            return;
        }

        document.querySelectorAll('#obatGallery .obat-choice').forEach(el => el.classList.remove('selected'));
        button.classList.add('selected');
        hiddenInput.value = foto;

        if (fileInput) {
            fileInput.value = '';
        }

        img.src = url;
        wrapper.style.display = 'block';
    }

    function previewFotoObat(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('preview-wrapper');
        const img = document.getElementById('preview-gambar');
        const hiddenInput = document.getElementById('gambar_pilihan');

        if (file) {
            if (hiddenInput) {
                hiddenInput.value = '';
            }
            document.querySelectorAll('#obatGallery .obat-choice').forEach(el => el.classList.remove('selected'));
            img.src = URL.createObjectURL(file);
            wrapper.style.display = 'block';
        } else if (!hiddenInput || !hiddenInput.value) {
            img.removeAttribute('src');
            wrapper.style.display = 'none';
        }
    }
</script>
