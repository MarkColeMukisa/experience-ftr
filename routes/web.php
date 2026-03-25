<?php

use App\Http\Controllers\ExperienceCalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExperienceCalculatorController::class, 'index'])->name('experience-calculator.index');
Route::post('/', [ExperienceCalculatorController::class, 'store'])->name('experience-calculator.store');
