<?php
 
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Periode;
use App\Models\User;
use App\Models\Vote;
use App\Services\SawService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private SawService $sawService) {}

    public function index()
    {
        $user = Auth::user();

        // Redirect Mahasiswa to their own dashboard
        if ($user->isMahasiswa()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $periodeAktif = Periode::where('status', 'aktif')->latest()->first();

        // Calculate Stats
        $stats = [
            'periode' => Periode::count(),
            'kriteria' => Kriteria::count(),
            'alternatif' => Alternatif::count(),
            'pemilih' => User::where('role', 'mahasiswa')->count(),
            'sudah_memilih' => Vote::count(),
            'belum_memilih' => User::where('role', 'mahasiswa')->count() - Vote::count(),
        ];

        $hasil = null;
        $chartSuara = [
            'labels' => [],
            'data' => [],
            'colors' => ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
        ];

        $chartSaw = [
            'labels' => [],
            'data' => [],
        ];

        if ($periodeAktif) {
            $hasil = $this->sawService->hitung($periodeAktif);

            $candidates = $periodeAktif->alternatifs()->orderBy('nama')->get();
            foreach ($candidates as $cand) {
                $chartSuara['labels'][] = $cand->nama;
                $chartSuara['data'][] = Vote::where('alternatif_id', $cand->id)->count();
            }

            if ($hasil && $hasil['lengkap']) {
                foreach ($hasil['ranking'] as $row) {
                    $chartSaw['labels'][] = $row['alternatif']->nama;
                    $chartSaw['data'][] = round($row['nilai'], 4);
                }
            }
        }

        return view('dashboard', compact('stats', 'periodeAktif', 'hasil', 'chartSuara', 'chartSaw'));
    }
}
