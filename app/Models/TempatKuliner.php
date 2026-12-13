<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatKuliner extends Model
{
    protected $table = 'tempat_kuliner';

    protected $primaryKey = 'id_tempat';

    protected $fillable = [
        'gambar',
        'nama_tempat',
        'alamat',
        'jenis_makanan',
        'jam_operasional',
        'deskripsi',
    ];

    /** Route model binding memakai kolom id_tempat. */
    public function getRouteKeyName(): string
    {
        return 'id_tempat';
    }

    /** Kode tampilan, contoh: TPT-001 */
    public function getKodeTempatAttribute(): string
    {
        return 'TPT-'.str_pad((string) $this->id_tempat, 3, '0', STR_PAD_LEFT);
    }

    /** URL gambar; memakai gambar bawaan bila file tidak ditemukan. */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('uploads/kuliner/'.$this->gambar))) {
            return asset('uploads/kuliner/'.$this->gambar);
        }

        return asset('images/placeholder.jpg');
    }

    /** Memecah "10:00 - 22:00 WIB" menjadi [buka, tutup]. */
    public function jamBukaTutup(): ?array
    {
        if (preg_match('/(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})/', (string) $this->jam_operasional, $m)) {
            return [
                sprintf('%02d:%02d', $m[1], $m[2]),
                sprintf('%02d:%02d', $m[3], $m[4]),
            ];
        }

        return null;
    }

    public function getJamBukaAttribute(): ?string
    {
        return $this->jamBukaTutup()[0] ?? null;
    }

    public function getJamTutupAttribute(): ?string
    {
        return $this->jamBukaTutup()[1] ?? null;
    }

    /** true = buka sekarang, false = tutup, null = format jam tidak dikenali. */
    public function getSedangBukaAttribute(): ?bool
    {
        $jam = $this->jamBukaTutup();
        if (! $jam) {
            return null;
        }

        [$buka, $tutup] = $jam;
        $sekarang = now('Asia/Jakarta')->format('H:i');

        return $buka <= $tutup
            ? ($sekarang >= $buka && $sekarang <= $tutup)
            : ($sekarang >= $buka || $sekarang <= $tutup); // buka melewati tengah malam
    }
}
