<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\TataTertib;
use Illuminate\Contracts\View\View;

class TataTertibController extends Controller
{
    public function index(): View
    {
        $peraturan = TataTertib::query()
            ->where('status', 'aktif')
            ->orderBy('nama_peraturan')
            ->get();

        return view('tata-tertib.index', compact('peraturan'));
    }
}
