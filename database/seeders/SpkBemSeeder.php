<?php
 
namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\Periode;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SpkBemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator SPK BEM',
                'email' => 'admin@uhnp.ac.id',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Active Periode
        $periode = Periode::updateOrCreate(
            ['nama' => 'Pemilihan Ketua BEM UHNP 2025/2026'],
            [
                'tahun' => '2025/2026',
                'deskripsi' => 'Seleksi calon ketua Badan Eksekutif Mahasiswa (BEM) Universitas HKBP Nommensen Pematangsiantar (UHNP) menggunakan metode SAW.',
                'status' => 'aktif',
            ]
        );

        // 3. Create Kriterias
        $kriterias = [
            ['kode' => 'C1', 'nama' => 'Indeks Prestasi Kumulatif (IPK)', 'bobot' => 0.20, 'jenis' => 'benefit', 'deskripsi' => 'Nilai akademik mahasiswa'],
            ['kode' => 'C2', 'nama' => 'Pengalaman Organisasi', 'bobot' => 0.20, 'jenis' => 'benefit', 'deskripsi' => 'Pengalaman aktif di organisasi kemahasiswaan'],
            ['kode' => 'C3', 'nama' => 'Kemampuan Kepemimpinan', 'bobot' => 0.25, 'jenis' => 'benefit', 'deskripsi' => 'Penilaian panel terhadap kepemimpinan'],
            ['kode' => 'C4', 'nama' => 'Kemampuan Komunikasi', 'bobot' => 0.15, 'jenis' => 'benefit', 'deskripsi' => 'Kemampuan public speaking dan komunikasi'],
            ['kode' => 'C5', 'nama' => 'Kreativitas & Inovasi', 'bobot' => 0.10, 'jenis' => 'benefit', 'deskripsi' => 'Ide program kerja kreatif'],
            ['kode' => 'C6', 'nama' => 'Jumlah Pelanggaran Tata Tertib', 'bobot' => 0.10, 'jenis' => 'cost', 'deskripsi' => 'Semakin sedikit pelanggaran semakin baik'],
        ];

        $kriteriaModels = [];
        foreach ($kriterias as $k) {
            $kriteriaModels[$k['kode']] = Kriteria::updateOrCreate(
                ['periode_id' => $periode->id, 'kode' => $k['kode']],
                array_merge($k, ['periode_id' => $periode->id])
            );
        }

        // 4. Create Candidates (Alternatifs)
        $calon = [
            ['nama' => 'Elisabeth Sitanggang', 'nim' => '220701001', 'prodi' => 'Sistem Informasi', 'fakultas' => 'Ilmu Komputer', 'jabatan' => 'Calon Ketua BEM'],
            ['nama' => 'Ravena Damanik', 'nim' => '220702015', 'prodi' => 'Teknik Informatika', 'fakultas' => 'Ilmu Komputer', 'jabatan' => 'Calon Ketua BEM'],
            ['nama' => 'Monica Batubara', 'nim' => '220503022', 'prodi' => 'Manajemen', 'fakultas' => 'Ekonomi', 'jabatan' => 'Calon Ketua BEM'],
            ['nama' => 'Novita Siagian', 'nim' => '220104008', 'prodi' => 'Hukum', 'fakultas' => 'Hukum & Ilmu Sosial', 'jabatan' => 'Calon Ketua BEM'],
            ['nama' => 'Leony Sinaga', 'nim' => '220801033', 'prodi' => 'Pendidikan Bahasa Inggris', 'fakultas' => 'Keguruan & Ilmu Pendidikan', 'jabatan' => 'Calon Ketua BEM'],
            ['nama' => 'Esther Rumahorbo', 'nim' => '220901001', 'prodi' => 'Akuntansi', 'fakultas' => 'Ekonomi', 'jabatan' => 'Calon Ketua BEM'],
        ];

        $alternatifModels = [];
        foreach ($calon as $c) {
            $alternatifModels[$c['nim']] = Alternatif::updateOrCreate(
                ['periode_id' => $periode->id, 'nim' => $c['nim']],
                array_merge($c, ['periode_id' => $periode->id])
            );
        }

        // 5. Create Students for Voting simulation
        $students = [
            ['name' => 'Michael Sinaga', 'username' => 'michael', 'nim' => '220701002', 'vote_for' => '220701001', 'scores' => [3.70, 80, 85, 90, 80, 0]],
            ['name' => 'Bryan Manalu', 'username' => 'bryan', 'nim' => '220701003', 'vote_for' => '220701001', 'scores' => [3.60, 85, 80, 85, 85, 0]],
            ['name' => 'Albert Manalu', 'username' => 'albert', 'nim' => '220701004', 'vote_for' => '220702015', 'scores' => [3.50, 78, 85, 87, 80, 1]],
            ['name' => 'Nahot Simanjuntak', 'username' => 'nahot', 'nim' => '220701005', 'vote_for' => '220503022', 'scores' => [3.72, 90, 92, 88, 85, 0]],
            ['name' => 'Rahul Sinurat', 'username' => 'rahul', 'nim' => '220701006', 'vote_for' => '220901001', 'scores' => [3.65, 90, 90, 90, 80, 0]],
            ['name' => 'Josua Hutahaean', 'username' => 'josua', 'nim' => '220701007', 'vote_for' => '220702015', 'scores' => [3.40, 75, 80, 85, 78, 2]],
            ['name' => 'Ravalona Manihuruk', 'username' => 'ravalona', 'nim' => '220701008', 'vote_for' => '220104008', 'scores' => [3.55, 78, 80, 82, 85, 0]],
            ['name' => 'Stefani Silalahi', 'username' => 'stefani', 'nim' => '220701009', 'vote_for' => '220801033', 'scores' => [3.60, 80, 85, 80, 82, 1]],
            ['name' => 'Pretty Tampubolon', 'username' => 'pretty', 'nim' => '220701010', 'vote_for' => '220701001', 'scores' => [3.68, 82, 88, 85, 88, 0]],
            ['name' => 'Deli Nainggolan', 'username' => 'deli', 'nim' => '220701011', 'vote_for' => '220702015', 'scores' => [3.50, 75, 82, 80, 75, 1]],
            ['name' => 'Joanda Nainggolan', 'username' => 'joanda', 'nim' => '220701012', 'vote_for' => '220503022', 'scores' => [3.75, 88, 90, 85, 80, 0]],
            ['name' => 'Angel Simatupang', 'username' => 'angel', 'nim' => '220701013', 'vote_for' => '220901001', 'scores' => [3.70, 85, 85, 88, 85, 0]],
            ['name' => 'Serenita Silalahi', 'username' => 'serenita', 'nim' => '220701014', 'vote_for' => '220701001', 'scores' => [3.62, 80, 80, 82, 80, 0]],
            ['name' => 'Irene Sinaga', 'username' => 'irene', 'nim' => '220701015', 'vote_for' => '220901001', 'scores' => [3.80, 92, 90, 92, 90, 0]],
            ['name' => 'Samuel Nainggolan', 'username' => 'samuel', 'nim' => '220701016', 'vote_for' => '220701001', 'scores' => [3.71, 82, 85, 88, 82, 0]],
            ['name' => 'Daniel Sitorus', 'username' => 'daniel', 'nim' => '220701017', 'vote_for' => '220702015', 'scores' => [3.45, 76, 80, 84, 78, 1]],
            ['name' => 'Andreas Pakpahan', 'username' => 'andreas', 'nim' => '220701018', 'vote_for' => '220503022', 'scores' => [3.65, 85, 88, 85, 82, 0]],
            ['name' => 'Yohana Hutapea', 'username' => 'yohana', 'nim' => '220701019', 'vote_for' => '220104008', 'scores' => [3.58, 80, 82, 84, 80, 0]],
            ['name' => 'Debora Simanjuntak', 'username' => 'debora', 'nim' => '220701020', 'vote_for' => '220801033', 'scores' => [3.62, 82, 86, 88, 85, 0]],
            ['name' => 'Ester Napitupulu', 'username' => 'estern', 'nim' => '220701021', 'vote_for' => '220901001', 'scores' => [3.78, 90, 88, 90, 88, 0]],
            ['name' => 'Ronaldo Marpaung', 'username' => 'ronaldo', 'nim' => '220701022', 'vote_for' => '220702015', 'scores' => [3.48, 75, 78, 82, 75, 1]],
            ['name' => 'Dian Lestari', 'username' => 'dian', 'nim' => '220701023', 'vote_for' => '220503022', 'scores' => [3.70, 88, 90, 86, 84, 0]],
            ['name' => 'Budi Santoso', 'username' => 'budi', 'nim' => '220701024', 'vote_for' => '220701001', 'scores' => [3.65, 84, 82, 85, 80, 0]],
            ['name' => 'Siti Rahma', 'username' => 'siti', 'nim' => '220701025', 'vote_for' => '220901001', 'scores' => [3.72, 86, 85, 88, 84, 0]],
            ['name' => 'Hendra Wijaya', 'username' => 'hendra', 'nim' => '220701026', 'vote_for' => '220104008', 'scores' => [3.52, 78, 80, 82, 78, 0]],
            ['name' => 'Melani Siregar', 'username' => 'melani', 'nim' => '220701027', 'vote_for' => '220801033', 'scores' => [3.60, 82, 84, 86, 82, 0]],
            ['name' => 'Roni Tambunan', 'username' => 'roni', 'nim' => '220701028', 'vote_for' => '220701001', 'scores' => [3.68, 85, 84, 88, 85, 0]],
            ['name' => 'Gaby Hutabarat', 'username' => 'gaby', 'nim' => '220701029', 'vote_for' => '220503022', 'scores' => [3.74, 90, 92, 90, 86, 0]],
            ['name' => 'Herianto Gultom', 'username' => 'herianto', 'nim' => '220701030', 'vote_for' => '220901001', 'scores' => [3.69, 84, 86, 85, 82, 0]],
            ['name' => 'Novianti Lumbantoruan', 'username' => 'noviantil', 'nim' => '220701031', 'vote_for' => '220702015', 'scores' => [3.54, 78, 82, 80, 76, 1]],
        ];

        $kodeUrut = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];

        foreach ($students as $s) {
            $user = User::updateOrCreate(
                ['username' => $s['username']],
                [
                    'name' => $s['name'],
                    'email' => $s['username'] . '@uhnp.ac.id',
                    'nim' => $s['nim'],
                    'role' => 'mahasiswa',
                    'password' => Hash::make('password'),
                ]
            );

            // Record Vote
            $targetAlt = $alternatifModels[$s['vote_for']];
            Vote::create([
                'user_id' => $user->id,
                'alternatif_id' => $targetAlt->id,
            ]);

            // Record Nilai for this vote
            foreach ($kodeUrut as $i => $kode) {
                $nilai = $s['scores'][$i];
                if ($kode === 'C6' && $nilai === 0) {
                    $nilai = 0.5; // default penalty or small value to avoid 0 cost calculation issues
                }
                Nilai::create([
                    'user_id' => $user->id,
                    'alternatif_id' => $targetAlt->id,
                    'kriteria_id' => $kriteriaModels[$kode]->id,
                    'nilai' => $nilai,
                ]);
            }
        }

        // Add some default global (non-user) values so calculations are never empty/broken for alternatives that might not have votes
        $defaultNilaiData = [
            '220701001' => [3.65, 85, 88, 90, 82, 0.5],
            '220702015' => [3.50, 78, 85, 87, 80, 1.0],
            '220503022' => [3.72, 90, 92, 88, 85, 0.5],
            '220104008' => [3.40, 75, 80, 85, 78, 2.0],
            '220801033' => [3.58, 82, 86, 92, 88, 1.0],
            '220901001' => [3.80, 88, 90, 85, 87, 0.5],
        ];

        foreach ($defaultNilaiData as $nim => $scores) {
            $alt = $alternatifModels[$nim];
            foreach ($kodeUrut as $i => $kode) {
                Nilai::updateOrCreate(
                    [
                        'user_id' => null,
                        'alternatif_id' => $alt->id,
                        'kriteria_id' => $kriteriaModels[$kode]->id,
                    ],
                    ['nilai' => $scores[$i]]
                );
            }
        }
    }
}
