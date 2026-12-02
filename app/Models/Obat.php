<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_obat',
        'gambar',
        'kategori',
        'stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    /**
     * Resolve local filesystem path for the medicine image if present.
     */
    public function resolveGambarPath(): ?string
    {
        if (empty($this->gambar)) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $this->gambar), '/');

        $publicObatPath = public_path('obat/' . $relative);
        if (is_file($publicObatPath)) {
            return $publicObatPath;
        }

        $publicPath = public_path($relative);
        if (is_file($publicPath)) {
            return $publicPath;
        }

        if (Storage::disk('public')->exists($relative)) {
            return Storage::disk('public')->path($relative);
        }

        return null;
    }

    /**
     * Get a safe, reliable URL for the medicine image, or null if unavailable.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (empty($this->gambar)) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        $relative = ltrim(str_replace('\\', '/', $this->gambar), '/');

        if (is_file(public_path('obat/' . $relative))) {
            $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
            return asset('obat/' . $encoded);
        }

        if (is_file(public_path($relative))) {
            $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
            return asset($encoded);
        }

        if (Storage::disk('public')->exists($relative)) {
            return route('obats.gambar', [
                'obat' => $this->id,
                'v'    => optional($this->updated_at)->timestamp ?? 0,
            ]);
        }

        return null;
    }
}
