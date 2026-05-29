<?php
 
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use App\Models\Periode;
use App\Services\SawService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function mahasiswa()
    {
        // Get all student users and eager-load their vote info
        $mahasiswa = User::where('role', 'mahasiswa')
            ->orderBy('name')
            ->get();

        // Calculate counts
        $totalMahasiswa = $mahasiswa->count();
        $sudahMemilih = Vote::count();
        $belumMemilih = $totalMahasiswa - $sudahMemilih;

        return view('admin.mahasiswa', compact('mahasiswa', 'totalMahasiswa', 'sudahMemilih', 'belumMemilih'));
    }

    public function eksporExcel()
    {
        $periodeAktif = Periode::where('status', 'aktif')->latest()->first();
        if (!$periodeAktif) {
            return back()->with('error', 'Belum ada periode aktif untuk diekspor.');
        }

        $sawService = app(SawService::class);
        $hasil = $sawService->hitung($periodeAktif);

        // Native CSV export logic (highly compatible with MS Excel)
        $filename = "Laporan_SPK_BEM_" . str_replace(' ', '_', $periodeAktif->nama) . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN KETUA BEM'];

        $callback = function() use ($periodeAktif, $hasil) {
            $file = fopen('php://output', 'w');

            // Title
            fputcsv($file, ['SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN KETUA BEM']);
            fputcsv($file, ['UNIVERSITAS HKBP NOMMENSEN PEMATANGSIANTAR (UHNP)']);
            fputcsv($file, ['Periode:', $periodeAktif->nama]);
            fputcsv($file, ['Tanggal Ekspor:', date('d-m-Y H:i:s')]);
            fputcsv($file, []);

            // 1. Kriteria & Bobot
            fputcsv($file, ['A. KRITERIA DAN BOBOT']);
            fputcsv($file, ['No', 'Kode', 'Nama Kriteria', 'Bobot', 'Jenis', 'Deskripsi']);
            
            $no = 1;
            foreach ($hasil['kriterias'] as $krit) {
                fputcsv($file, [
                    $no++,
                    $krit->kode,
                    $krit->nama,
                    $krit->bobot,
                    ucfirst($krit->jenis),
                    $krit->deskripsi
                ]);
            }
            fputcsv($file, []);

            // 2. Data Alternatif
            fputcsv($file, ['B. DATA KANDIDAT CALON']);
            fputcsv($file, ['No', 'Nama Calon', 'NIM', 'Program Studi', 'Fakultas', 'Jabatan']);
            
            $no = 1;
            foreach ($hasil['alternatifs'] as $alt) {
                fputcsv($file, [
                    $no++,
                    $alt->nama,
                    $alt->nim,
                    $alt->prodi,
                    $alt->fakultas,
                    $alt->jabatan
                ]);
            }
            fputcsv($file, []);

            // 3. Statistik Suara
            fputcsv($file, ['C. PEROLEHAN SUARA VOTING']);
            fputcsv($file, ['No', 'Nama Calon', 'NIM', 'Jumlah Suara', 'Persentase']);
            
            $totalVotes = Vote::count();
            $no = 1;
            foreach ($hasil['alternatifs'] as $alt) {
                $votes = Vote::where('alternatif_id', $alt->id)->count();
                $percentage = $totalVotes > 0 ? ($votes / $totalVotes) * 100 : 0;
                fputcsv($file, [
                    $no++,
                    $alt->nama,
                    $alt->nim,
                    $votes,
                    number_format($percentage, 2) . '%'
                ]);
            }
            fputcsv($file, []);

            // 4. Hasil Ranking SAW
            fputcsv($file, ['D. HASIL PERHITUNGAN DAN RANKING AKHIR (SAW)']);
            fputcsv($file, ['Rank', 'Nama Calon', 'NIM', 'Program Studi', 'Skor Preferensi (Vi)', 'Keterangan']);
            
            if ($hasil['lengkap']) {
                foreach ($hasil['ranking'] as $row) {
                    fputcsv($file, [
                        $row['rank'],
                        $row['alternatif']->nama,
                        $row['alternatif']->nim,
                        $row['alternatif']->prodi,
                        number_format($row['nilai'], 4),
                        $row['rank'] == 1 ? 'Direkomendasikan (Peringkat Teratas)' : '-'
                    ]);
                }
            } else {
                fputcsv($file, ['Data penilaian kriteria belum lengkap.']);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
