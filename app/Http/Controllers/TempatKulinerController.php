<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TempatKulinerController extends Controller
{
    /** Folder penyimpanan gambar (relatif terhadap folder public). */
    private const FOLDER = 'uploads/kuliner';

    /** Daftar data (DataTables). */
    public function index()
    {
        $tempat = TempatKuliner::query()->orderByDesc('id_tempat')->get();

        return view('admin.kuliner.index', compact('tempat'));
    }

    /** Form tambah data. */
    public function create()
    {
        return view('admin.kuliner.create', [
            'jenisSaran' => $this->jenisSaran(),
        ]);
    }

    /** Simpan data baru. */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $this->simpanGambar($request->file('gambar'));

        TempatKuliner::create($data);

        return redirect()->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil ditambahkan.');
    }

    /** Detail satu data. */
    public function show(TempatKuliner $kuliner)
    {
        return view('admin.kuliner.show', ['tempat' => $kuliner]);
    }

    /** Form ubah data. */
    public function edit(TempatKuliner $kuliner)
    {
        return view('admin.kuliner.edit', [
            'tempat' => $kuliner,
            'jenisSaran' => $this->jenisSaran(),
        ]);
    }

    /** Perbarui data. */
    public function update(Request $request, TempatKuliner $kuliner): RedirectResponse
    {
        $data = $this->validasi($request, false);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($kuliner->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        }

        $kuliner->update($data);

        return redirect()->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil diperbarui.');
    }

    /** Hapus data beserta file gambarnya. */
    public function destroy(TempatKuliner $kuliner): RedirectResponse
    {
        $nama = $kuliner->nama_tempat;

        $this->hapusGambar($kuliner->gambar);
        $kuliner->delete();

        return redirect()->route('admin.kuliner.index')
            ->with('success', "Data \"{$nama}\" berhasil dihapus.");
    }

    /** Laporan seluruh data dalam format PDF. */
    public function exportPdf(Request $request)
    {
        $pdf = Pdf::loadView('admin.kuliner.pdf', [
            'tempat' => TempatKuliner::query()->orderBy('id_tempat')->get(),
            'dicetakOleh' => $request->user()->name,
            'tanggalCetak' => now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i').' WIB',
        ])->setPaper('a4', 'landscape');

        $namaFile = 'Laporan-Data-Tempat-Kuliner-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf';

        return $request->boolean('unduh') ? $pdf->download($namaFile) : $pdf->stream($namaFile);
    }

    /* ----------------------------------------------------------------- */

    /**
     * Validasi input. Dua input jam (buka & tutup) digabung menjadi
     * satu kolom jam_operasional, misalnya "10:00 - 22:00 WIB".
     */
    private function validasi(Request $request, bool $baru): array
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'min:3', 'max:100'],
            'jenis_makanan' => ['required', 'string', 'max:60'],
            'alamat' => ['required', 'string', 'min:10', 'max:255'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'different:jam_buka'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.string' => ':attribute maksimal :max karakter.',
            'date_format' => 'Format :attribute tidak valid (gunakan HH:MM).',
            'different' => ':attribute tidak boleh sama dengan jam buka.',
            'gambar.required' => 'Gambar wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah, periksa ukuran file (maks. 2 MB).',
        ], [
            'nama_tempat' => 'Nama tempat',
            'jenis_makanan' => 'Jenis makanan',
            'alamat' => 'Alamat',
            'jam_buka' => 'Jam buka',
            'jam_tutup' => 'Jam tutup',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar',
        ]);

        $validated['jam_operasional'] = $validated['jam_buka'].' - '.$validated['jam_tutup'].' WIB';
        unset($validated['jam_buka'], $validated['jam_tutup'], $validated['gambar']);

        return $validated;
    }

    private function simpanGambar(UploadedFile $file): string
    {
        File::ensureDirectoryExists(public_path(self::FOLDER));

        $nama = now()->format('YmdHis').'-'.Str::lower(Str::random(8)).'.'.$file->guessExtension();
        $file->move(public_path(self::FOLDER), $nama);

        return $nama;
    }

    private function hapusGambar(?string $nama): void
    {
        if ($nama && File::exists(public_path(self::FOLDER.'/'.$nama))) {
            File::delete(public_path(self::FOLDER.'/'.$nama));
        }
    }

    /** Saran jenis makanan untuk datalist pada form. */
    private function jenisSaran()
    {
        return TempatKuliner::query()->select('jenis_makanan')->distinct()->orderBy('jenis_makanan')->pluck('jenis_makanan');
    }
}
