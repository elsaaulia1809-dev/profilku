<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillController;

// HOMEPAGE → PROFIL
Route::get('/', function () {
    return view('profile');
});

// HALAMAN SKILL
Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
Route::delete('/skills/{id}', [SkillController::class, 'destroy'])->name('skills.destroy');
