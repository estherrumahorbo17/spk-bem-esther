<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $periodeId = $request->get('periode_id');
        $periodes = Periode::orderByDesc('tahun')->get();
        $periodeAktif = $periodeId
            ? Periode::find($periodeId)
            : Periode::where('status', 'aktif')->latest()->first();

        $kriterias = collect();
        $alternatifs = collect();
        $matriks = [];

        if ($periodeAktif) {
            $kriterias = $periodeAktif->kriterias()->orderBy('kode')->get();
            $alternatifs = $periodeAktif->alternatifs()->orderBy('nama')->get();

            foreach ($alternatifs as $alt) {
                $nilaiMap = Nilai::where('alternatif_id', $alt->id)->pluck('nilai', 'kriteria_id');
                foreach ($kriterias as $krit) {
                    $matriks[$alt->id][$krit->id] = $nilaiMap[$krit->id] ?? null;
                }
            }
        }

        return view('nilai.index', compact(
            'periodes',
            'periodeAktif',
            'kriterias',
            'alternatifs',
            'matriks'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periodes,id'],
            'nilai' => ['required', 'array'],
            'nilai.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($data['nilai'] as $alternatifId => $kriteriaNilai) {
            foreach ($kriteriaNilai as $kriteriaId => $nilai) {
                if ($nilai === null || $nilai === '') {
                    continue;
                }

                Nilai::updateOrCreate(
                    [
                        'alternatif_id' => $alternatifId,
                        'kriteria_id' => $kriteriaId,
                    ],
                    ['nilai' => $nilai]
                );
            }
        }

        return redirect()->route('nilai.index', ['periode_id' => $data['periode_id']])
            ->with('success', 'Nilai alternatif berhasil disimpan.');
    }
}
