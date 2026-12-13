<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $semua = TempatKuliner::all();

        $distribusi = TempatKuliner::query()
            ->select('jenis_makanan', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_makanan')
            ->orderByDesc('total')
            ->get();

        return view('admin.dashboard', [
            'total' => $semua->count(),
            'jumlahJenis' => $distribusi->count(),
            'sedangBuka' => $semua->filter(fn ($t) => $t->sedang_buka === true)->count(),
            'bulanIni' => TempatKuliner::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(),
            'distribusi' => $distribusi,
            'terbaru' => TempatKuliner::query()->latest('id_tempat')->take(5)->get(),
        ]);
    }
}
