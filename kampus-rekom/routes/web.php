<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\KuesionerController;

Route::get('/', [RekomendasiController::class, 'landing'])->name('landing');

Route::middleware(['auth'])->group(function () {
    // Kuesioner
    Route::get('/kuesioner', [KuesionerController::class, 'index'])->name('kuesioner');
    Route::post('/kuesioner', [KuesionerController::class, 'submit'])->name('kuesioner.submit');

    // Rekomendasi
    Route::get('/form', [RekomendasiController::class, 'form'])->name('form');
    Route::get('/hasil', [RekomendasiController::class, 'hasil'])->name('hasil');

    // Simpan rating dari form manual
    Route::post('/simpan-rating', function(Request $request) {
        $rekomendasi = $request->input('rekomendasi');
        $mbti = $request->input('mbti_type');

        foreach ($rekomendasi as $item) {
            \App\Models\Rating::create([
                'user_id'   => auth()->id(),
                'mbti_type' => $mbti,
                'jurusan'   => $item['jurusan'],
                'rating'    => $item['skor'] ?? $item['rata_rata_rating'] ?? 0,
            ]);
        }

        return response()->json(['ok' => true]);
    });

    // Clear session
    Route::post('/clear-session', function() {
        session()->forget(['hasil_rekomendasi', 'mbti_selected']);
        return response()->json(['ok' => true]);
    });
});

Auth::routes();