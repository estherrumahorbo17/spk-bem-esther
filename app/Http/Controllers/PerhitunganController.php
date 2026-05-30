<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerhitunganController extends Controller
{
    public function __construct(private SawService $sawService) {}

    public function index(Request $request): View
    {
        $periodeId = $request->get('periode_id');
        $periodes = Periode::orderByDesc('tahun')->get();
        $periodeAktif = $periodeId
            ? Periode::find($periodeId)
            : Periode::where('status', 'aktif')->latest()->first();

        $hasil = $periodeAktif ? $this->sawService->hitung($periodeAktif) : null;

        return view('perhitungan.index', compact('periodes', 'periodeAktif', 'hasil'));
    }

    public function cetak(Request $request): View
    {
        $periodeId = $request->get('periode_id');
        $periodeAktif = $periodeId
            ? Periode::find($periodeId)
            : Periode::where('status', 'aktif')->latest()->first();

        $hasil = $periodeAktif ? $this->sawService->hitung($periodeAktif) : null;

        return view('perhitungan.cetak', compact('periodeAktif', 'hasil'));
    }
}
