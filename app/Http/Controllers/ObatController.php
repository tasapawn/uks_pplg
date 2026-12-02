<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('obats.index', compact('obats'));
    }

    public function create()
    {
        $tipe = 'obat';
        $daftarFotoObat = $this->getPublicObatImages();

        return view('create', compact('tipe', 'daftarFotoObat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat'          => ['required', 'string', 'max:255'],
            'kategori'           => ['required', 'string', 'max:255'],
            'gambar'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'gambar_pilihan'     => ['nullable', 'string', 'max:255'],
            'stok'               => ['required', 'integer', 'min:0'],
            'satuan'             => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['required', 'date'],
        ]);

        $gambarPath = $this->resolveGambarInput($request);

        Obat::create([
            'nama_obat'          => $validated['nama_obat'],
            'kategori'           => $validated['kategori'],
            'gambar'             => $gambarPath,
            'stok'               => $validated['stok'],
            'satuan'             => $validated['satuan'],
            'tanggal_kadaluarsa' => $validated['tanggal_kadaluarsa'],
        ]);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $tipe = 'obat';
        $daftarFotoObat = $this->getPublicObatImages();

        return view('edit', compact('tipe', 'obat', 'daftarFotoObat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat'          => ['required', 'string', 'max:255'],
            'kategori'           => ['required', 'string', 'max:255'],
            'gambar'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'gambar_pilihan'     => ['nullable', 'string', 'max:255'],
            'stok'               => ['required', 'integer', 'min:0'],
            'satuan'             => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['required', 'date'],
        ]);

        $gambarBaru = $this->resolveGambarInput($request);
        if ($gambarBaru !== null) {
            if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $validated['gambar'] = $gambarBaru;
        } else {
            unset($validated['gambar']);
        }
        unset($validated['gambar_pilihan']);

        $obat->update($validated);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    public function gambar(Obat $obat)
    {
        $path = $obat->resolveGambarPath();

        if ($path === null || !is_file($path)) {
            abort(404);
        }

        $stream = @fopen($path, 'rb');
        if ($stream === false) {
            abort(404);
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
        ];
        $mimeType = $mimeMap[$ext] ?? (@mime_content_type($path) ?: 'application/octet-stream');

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type'   => $mimeType,
            'Content-Length' => (string) filesize($path),
            'Cache-Control'  => 'public, max-age=86400',
        ]);
    }

    /**
     * Get image filenames available in public/obat.
     *
     * @return list<string>
     */
    private function getPublicObatImages(): array
    {
        $dir = public_path('obat');
        if (!is_dir($dir)) {
            return [];
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $files = [];

        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $full = $dir . DIRECTORY_SEPARATOR . $entry;
            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (is_file($full) && in_array($ext, $allowedExt, true)) {
                $files[] = $entry;
            }
        }

        natcasesort($files);

        return array_values($files);
    }

    /**
     * Resolve uploaded file (stored in public/obat) or chosen preset image from public/obat.
     */
    private function resolveGambarInput(Request $request): ?string
    {
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $dir = public_path('obat');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = time() . '_' . Str::slug($baseName ?: 'obat') . '.' . $ext;
            $file->move($dir, $filename);

            return $filename;
        }

        if ($request->filled('gambar_pilihan')) {
            $chosen = basename((string) $request->input('gambar_pilihan'));
            if (is_file(public_path('obat/' . $chosen))) {
                return $chosen;
            }
        }

        return null;
    }
}
