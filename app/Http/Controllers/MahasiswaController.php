<?php
 
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Nilai;
use App\Models\Periode;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $periodeAktif = Periode::where('status', 'aktif')->latest()->first();

        $stats = [
            'kandidat' => $periodeAktif ? $periodeAktif->alternatifs()->count() : 0,
            'pemilih' => \App\Models\User::where('role', 'mahasiswa')->count(),
            'sudah_memilih' => Vote::count(),
        ];

        // Prepare chart data for perolehan suara
        $chartData = [
            'labels' => [],
            'data' => [],
            'colors' => ['#ffd700', '#c0c0c0', '#cd7f32', '#4bc0c0', '#9966ff', '#ff9f40'],
        ];

        if ($periodeAktif) {
            $candidates = $periodeAktif->alternatifs()->get();
            foreach ($candidates as $cand) {
                $chartData['labels'][] = $cand->nama;
                $chartData['data'][] = Vote::where('alternatif_id', $cand->id)->count();
            }
        }

        $myVote = Vote::where('user_id', $user->id)->first();

        return view('mahasiswa.dashboard', compact('stats', 'periodeAktif', 'chartData', 'myVote'));
    }

    public function kandidat()
    {
        $user = Auth::user();
        $periodeAktif = Periode::where('status', 'aktif')->latest()->first();
        $alternatifs = collect();
        $kriterias = collect();
        $myVote = Vote::where('user_id', $user->id)->first();

        if ($periodeAktif) {
            $alternatifs = $periodeAktif->alternatifs()->orderBy('nama')->get();
            $kriterias = $periodeAktif->kriterias()->orderBy('kode')->get();
        }

        return view('mahasiswa.kandidat', compact('periodeAktif', 'alternatifs', 'kriterias', 'myVote'));
    }

    public function vote(Request $request, Alternatif $alternatif)
    {
        $user = Auth::user();

        // 1. Check if user already voted
        $exists = Vote::where('user_id', $user->id)->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah menggunakan hak suara Anda sebelumnya.');
        }

        // 2. Validate kriteria scores
        $kriterias = $alternatif->periode->kriterias;
        $rules = [];
        foreach ($kriterias as $krit) {
            $rules['kriteria_' . $krit->id] = ['required', 'numeric', 'min:0', 'max:100'];
        }

        $request->validate($rules);

        // 3. Save Vote record
        Vote::create([
            'user_id' => $user->id,
            'alternatif_id' => $alternatif->id,
        ]);

        // 4. Save Nilai records
        foreach ($kriterias as $krit) {
            Nilai::create([
                'user_id' => $user->id,
                'alternatif_id' => $alternatif->id,
                'kriteria_id' => $krit->id,
                'nilai' => $request->input('kriteria_' . $krit->id),
            ]);
        }

        return redirect()->route('mahasiswa.profil')
            ->with('success', 'Terima kasih! Suara dan penilaian Anda untuk ' . $alternatif->nama . ' telah berhasil dikirim.');
    }

    public function profil()
    {
        $user = Auth::user();
        $myVote = Vote::where('user_id', $user->id)->with('alternatif')->first();

        return view('mahasiswa.profil', compact('user', 'myVote'));
    }

    public function resetVote()
    {
        $user = Auth::user();

        // Delete user's vote
        Vote::where('user_id', $user->id)->delete();

        // Delete user's scores
        Nilai::where('user_id', $user->id)->delete();

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pilihan suara Anda berhasil dibatalkan. Anda sekarang dapat memilih kembali!');
    }
}
