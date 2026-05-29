<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Periode;
use Illuminate\Support\Collection;

class SawService
{
    /**
     * @return array{
     *   periode: Periode,
     *   kriterias: Collection<int, Kriteria>,
     *   alternatifs: Collection<int, Alternatif>,
     *   matriks: array<int, array<int, float>>,
     *   normalisasi: array<int, array<int, float>>,
     *   terbobot: array<int, array<int, float>>,
     *   preferensi: array<int, float>,
     *   ranking: array<int, array{alternatif: Alternatif, nilai: float, rank: int}>,
     *   total_bobot: float,
     *   lengkap: bool,
     *   pesan: string|null
     * }
     */
    public function hitung(Periode $periode): array
    {
        $kriterias = $periode->kriterias()->orderBy('kode')->get();
        $alternatifs = $periode->alternatifs()->orderBy('nama')->get();

        $matriks = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                // Get average of values given by voting students (where user_id is not null)
                $averageScore = $alt->nilais()
                    ->where('kriteria_id', $krit->id)
                    ->whereNotNull('user_id')
                    ->avg('nilai');

                if ($averageScore !== null && $averageScore > 0) {
                    $matriks[$alt->id][$krit->id] = (float) $averageScore;
                } else {
                    // Fallback to default/admin score (where user_id is null)
                    $defaultScore = $alt->nilais()
                        ->where('kriteria_id', $krit->id)
                        ->whereNull('user_id')
                        ->value('nilai');
                    $matriks[$alt->id][$krit->id] = (float) ($defaultScore ?? 0);
                }
            }
        }

        $lengkap = $this->cekKelengkapan($alternatifs, $kriterias, $matriks);
        $pesan = null;

        if ($kriterias->isEmpty()) {
            $pesan = 'Belum ada kriteria untuk periode ini.';
        } elseif ($alternatifs->isEmpty()) {
            $pesan = 'Belum ada alternatif calon untuk periode ini.';
        } elseif (! $lengkap) {
            $pesan = 'Matriks nilai belum lengkap. Lengkapi semua nilai alternatif per kriteria.';
        }

        $normalisasi = [];
        $terbobot = [];
        $preferensi = [];

        if ($lengkap && $kriterias->isNotEmpty()) {
            foreach ($kriterias as $krit) {
                $kolom = collect($alternatifs)->map(fn ($a) => $matriks[$a->id][$krit->id]);
                $max = $kolom->max();
                $min = $kolom->min();

                foreach ($alternatifs as $alt) {
                    $x = $matriks[$alt->id][$krit->id];
                    if ($krit->isBenefit()) {
                        $r = $max > 0 ? $x / $max : 0;
                    } else {
                        $r = $x > 0 ? $min / $x : 0;
                    }
                    $normalisasi[$alt->id][$krit->id] = round($r, 6);
                    $terbobot[$alt->id][$krit->id] = round($r * (float) $krit->bobot, 6);
                }
            }

            foreach ($alternatifs as $alt) {
                $preferensi[$alt->id] = round(
                    collect($terbobot[$alt->id] ?? [])->sum(),
                    6
                );
            }
        }

        $ranking = collect($preferensi)
            ->map(fn ($nilai, $altId) => [
                'alternatif' => $alternatifs->firstWhere('id', $altId),
                'nilai' => $nilai,
            ])
            ->sortByDesc('nilai')
            ->values()
            ->map(function ($item, $index) {
                $item['rank'] = $index + 1;

                return $item;
            })
            ->all();

        return [
            'periode' => $periode,
            'kriterias' => $kriterias,
            'alternatifs' => $alternatifs,
            'matriks' => $matriks,
            'normalisasi' => $normalisasi,
            'terbobot' => $terbobot,
            'preferensi' => $preferensi,
            'ranking' => $ranking,
            'total_bobot' => round($kriterias->sum('bobot'), 4),
            'lengkap' => $lengkap,
            'pesan' => $pesan,
        ];
    }

    private function cekKelengkapan(Collection $alternatifs, Collection $kriterias, array $matriks): bool
    {
        if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
            return false;
        }

        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $nilai = $matriks[$alt->id][$krit->id] ?? 0;
                if ($nilai <= 0) {
                    return false;
                }
            }
        }

        return true;
    }
}
