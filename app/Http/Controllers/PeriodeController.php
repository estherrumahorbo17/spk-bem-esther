<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeriodeController extends Controller
{
    public function index(): View
    {
        $periodes = Periode::latest()->paginate(10);

        return view('periode.index', compact('periodes'));
    }

    public function create(): View
    {
        return view('periode.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'string', 'max:9'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,selesai'],
        ]);

        if ($data['status'] === 'aktif') {
            Periode::where('status', 'aktif')->update(['status' => 'selesai']);
        }

        Periode::create($data);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    public function edit(Periode $periode): View
    {
        return view('periode.edit', compact('periode'));
    }

    public function update(Request $request, Periode $periode)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'string', 'max:9'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,selesai'],
        ]);

        if ($data['status'] === 'aktif') {
            Periode::where('status', 'aktif')->where('id', '!=', $periode->id)->update(['status' => 'selesai']);
        }

        $periode->update($data);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil diperbarui.');
    }

    public function destroy(Periode $periode)
    {
        $periode->delete();

        return redirect()->route('periode.index')->with('success', 'Periode berhasil dihapus.');
    }
}
