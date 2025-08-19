<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\DecisionTreeService;
use App\Services\SawService;
use App\Support\Category;

class EvaluationController extends Controller
{
    public function index(DecisionTreeService $dt, SawService $saw)
    {
        $students = Student::all();

        // Decision Tree labels
        $dtResults = [];
        foreach ($students as $s) {
            $dtResults[$s->id] = $dt->classify($s);
        }

        // SAW ranking
        $sawRows = $saw->evaluate();

        // Data untuk chart (Top N)
        $limit = (int) config('saw.chart_limit', 7);
        $top   = array_slice($sawRows, 0, $limit);

        // Label kategori per kriteria (untuk tampilan)
        $categories = [];
        foreach ($students as $s) {
            $categories[$s->id] = [
                'disiplin'    => Category::label($s->disiplin),
                'sikap'       => Category::label($s->sikap),
                'nilai_rapor' => Category::label($s->nilai_rapor),
            ];
        }

        return view('evaluation.index', compact('students','dtResults','sawRows','top','categories'));
    }
}
