<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $tempat = TempatKuliner::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_tempat', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%")
                        ->orWhere('jenis_makanan', 'like', "%{$q}%");
                });
            })
            ->when($jenis !== '', fn ($query) => $query->where('jenis_makanan', $jenis))
            ->orderBy('nama_tempat')
            ->paginate(9)
            ->withQueryString();

        return view('home', [
            'tempat' => $tempat,
            'jenisList' => TempatKuliner::query()->select('jenis_makanan')->distinct()->orderBy('jenis_makanan')->pluck('jenis_makanan'),
            'total' => TempatKuliner::count(),
            'unggulan' => TempatKuliner::query()->latest('id_tempat')->take(3)->get(),
            'q' => $q,
            'jenis' => $jenis,
        ]);
    }
}
