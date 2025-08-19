<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EvaluationController;

Route::get('/', function () {
    return redirect()->route('evaluation.index');
});

Route::resource('students', StudentController::class)->except(['show']);

Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluation.index');
