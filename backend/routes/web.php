<?php

use App\Http\Controllers\QuantumTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('quantum-topics.index'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::resource('quantum-topics', QuantumTopicController::class);
Route::patch('quantum-topics/{quantumTopic}/bookmark', [QuantumTopicController::class, 'toggleBookmark'])
    ->name('quantum-topics.bookmark');
Route::post('quantum-topics/{quantumTopic}/complete', [QuantumTopicController::class, 'markCompleted'])
    ->name('quantum-topics.complete');

Route::get('kiya', function () {
    return view('kiya');
});

require __DIR__.'/settings.php';
