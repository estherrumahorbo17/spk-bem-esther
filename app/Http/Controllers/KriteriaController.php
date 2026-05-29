<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(Request $request): View
    {
        $periodeId = $request->get('periode_id');
        $periodes = Periode::orderByDesc('tahun')->get();
        $periodeAktif = $periodeId
            ? Periode::find($periodeId)
            : Periode::where('status', 'aktif')->latest()->first();

        $kriterias = Kriteria::with('periode')
            ->when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
            ->orderBy('kode')
            ->paginate(15);

        $totalBobot = $periodeAktif
            ? Kriteria::where('periode_id', $periodeAktif->id)->sum('bobot')
            : 0;

        return view('kriteria.index', compact('kriterias', 'periodes', 'periodeAktif', 'totalBobot'));
    }

    public function create(): View
    {
        $periodes = Periode::orderByDesc('tahun')->get();

        return view('kriteria.create', compact('periodes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periodes,id'],
            'kode' => ['required', 'string', 'max:10'],
            'nama' => ['required', 'string', 'max:255'],
            'bobot' => ['required', 'numeric', 'min:0.0001', 'max:1'],
            'jenis' => ['required', 'in:benefit,cost'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Kriteria::create($data);

        return redirect()->route('kriteria.index', ['periode_id' => $data['periode_id']])
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria): View
    {
        $periodes = Periode::orderByDesc('tahun')->get();

        return view('kriteria.edit', compact('kriteria', 'periodes'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periodes,id'],
            'kode' => ['required', 'string', 'max:10'],
            'nama' => ['required', 'string', 'max:255'],
            'bobot' => ['required', 'numeric', 'min:0.0001', 'max:1'],
            'jenis' => ['required', 'in:benefit,cost'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kriteria->update($data);

        return redirect()->route('kriteria.index', ['periode_id' => $data['periode_id']])
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $periodeId = $kriteria->periode_id;
        $kriteria->delete();

        return redirect()->route('kriteria.index', ['periode_id' => $periodeId])
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}
