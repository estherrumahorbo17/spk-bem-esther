<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlternatifController extends Controller
{
    public function index(Request $request): View
    {
        $periodeId = $request->get('periode_id');
        $periodes = Periode::orderByDesc('tahun')->get();
        $periodeAktif = $periodeId
            ? Periode::find($periodeId)
            : Periode::where('status', 'aktif')->latest()->first();

        $alternatifs = Alternatif::with('periode')
            ->when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
            ->orderBy('nama')
            ->paginate(15);

        return view('alternatif.index', compact('alternatifs', 'periodes', 'periodeAktif'));
    }

    public function create(): View
    {
        $periodes = Periode::orderByDesc('tahun')->get();

        return view('alternatif.create', compact('periodes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periodes,id'],
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20'],
            'prodi' => ['required', 'string', 'max:255'],
            'fakultas' => ['nullable', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/kandidat'), $filename);
            $data['foto'] = 'uploads/kandidat/' . $filename;
        }

        Alternatif::create($data);

        return redirect()->route('alternatif.index', ['periode_id' => $data['periode_id']])
            ->with('success', 'Alternatif calon berhasil ditambahkan.');
    }

    public function edit(Alternatif $alternatif): View
    {
        $periodes = Periode::orderByDesc('tahun')->get();

        return view('alternatif.edit', compact('alternatif', 'periodes'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periodes,id'],
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20'],
            'prodi' => ['required', 'string', 'max:255'],
            'fakultas' => ['nullable', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($alternatif->foto && file_exists(public_path($alternatif->foto))) {
                @unlink(public_path($alternatif->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/kandidat'), $filename);
            $data['foto'] = 'uploads/kandidat/' . $filename;
        }

        $alternatif->update($data);

        return redirect()->route('alternatif.index', ['periode_id' => $data['periode_id']])
            ->with('success', 'Alternatif calon berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        $periodeId = $alternatif->periode_id;

        if ($alternatif->foto && file_exists(public_path($alternatif->foto))) {
            @unlink(public_path($alternatif->foto));
        }

        $alternatif->delete();

        return redirect()->route('alternatif.index', ['periode_id' => $periodeId])
            ->with('success', 'Alternatif calon berhasil dihapus.');
    }
}
