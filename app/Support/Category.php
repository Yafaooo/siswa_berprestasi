<?php

namespace App\Support;

class Category
{
    /**
     * Mengembalikan label kategori (Sangat baik/Baik/Cukup/Kurang)
     * sesuai rentang nilai 0..100.
     */
    public static function label(int $value): string
    {
        if ($value >= 90 && $value <= 100) return 'Sangat baik';
        if ($value >= 80 && $value < 89)   return 'Baik';
        if ($value >= 70 && $value < 80)   return 'Cukup';
        return 'Kurang'; // 0..69
    }
}
