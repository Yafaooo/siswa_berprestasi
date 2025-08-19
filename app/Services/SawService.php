<?php

namespace App\Services;

use App\Models\Student;

class SawService
{
    protected array $weights;
    protected array $benefit;

    public function __construct()
    {
        $this->weights = config('saw.weights');
        $this->benefit = config('saw.benefit');
    }

    /**
     * Hitung skor SAW untuk semua siswa.
     * Return: array berisi [student, normalized, score]
     */
    public function evaluate()
    {
        $students = Student::all();

        // Cari nilai max/min setiap kriteria
        $max = [
            'disiplin'    => $students->max('disiplin')    ?: 1,
            'sikap'       => $students->max('sikap')       ?: 1,
            'nilai_rapor' => $students->max('nilai_rapor') ?: 1,
        ];
        $min = [
            'disiplin'    => $students->min('disiplin')    ?: 1,
            'sikap'       => $students->min('sikap')       ?: 1,
            'nilai_rapor' => $students->min('nilai_rapor') ?: 1,
        ];

        $rows = [];
        foreach ($students as $s) {
            $norm = [];
            foreach (['disiplin','sikap','nilai_rapor'] as $k) {
                if (($this->benefit[$k] ?? true) === true) {
                    // benefit: nilai / max
                    $norm[$k] = $s->{$k} / ($max[$k] ?: 1);
                } else {
                    // cost: min / nilai
                    $norm[$k] = ($min[$k] ?: 1) / max($s->{$k}, 1);
                }
            }
            // skor
            $score =
                ($norm['disiplin']    * $this->weights['disiplin']) +
                ($norm['sikap']       * $this->weights['sikap']) +
                ($norm['nilai_rapor'] * $this->weights['nilai_rapor']);

            $rows[] = [
                'student'    => $s,
                'normalized' => $norm,
                'score'      => round($score, 4),
            ];
        }

        // Urutkan skor desc
        usort($rows, fn($a, $b) => $b['score'] <=> $a['score']);

        return $rows;
    }
}
