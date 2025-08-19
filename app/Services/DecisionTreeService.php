<?php

namespace App\Services;

use App\Models\Student;

class DecisionTreeService
{
    /**
     * Klasifikasikan tiap siswa menjadi:
     * - "Berprestasi"   : minimal 2 kriteria "Sangat baik" (>=90) dan tidak ada yang "Kurang" (<70)
     * - "Pertimbangan"  : tidak memenuhi "Berprestasi", tetapi semua kriteria >=70
     * - "Tidak"         : jika ada salah satu kriteria <70
     *
     * Aturan ini adalah decision tree berbasis ambang yang jelas dan mudah diaudit.
     */
    public function classify(Student $s): string
    {
        $scores = [
            'disiplin'    => $s->disiplin,
            'sikap'       => $s->sikap,
            'nilai_rapor' => $s->nilai_rapor,
        ];

        if (min($scores) < 70) {
            return 'Tidak';
        }

        $countSangatBaik = 0;
        foreach ($scores as $v) {
            if ($v >= 90) $countSangatBaik++;
        }

        if ($countSangatBaik >= 2) {
            return 'Berprestasi';
        }

        return 'Pertimbangan';
    }
}
