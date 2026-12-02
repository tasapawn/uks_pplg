@if ($obat->gambar_url)
    <img src="{{ $obat->gambar_url }}"
         alt="Gambar {{ $obat->nama_obat }}"
         class="obat-thumb"
         loading="lazy"
         onerror="this.classList.add('is-hidden'); if (this.nextElementSibling) { this.nextElementSibling.classList.remove('is-hidden'); }">
    <div class="obat-thumb-empty is-hidden" title="Gambar tidak tersedia">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
            <path d="m8.5 8.5 7 7"/>
        </svg>
    </div>
@else
    <div class="obat-thumb-empty" title="Belum ada gambar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
            <path d="m8.5 8.5 7 7"/>
        </svg>
    </div>
@endif
