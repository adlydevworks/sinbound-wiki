<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WikiController;
use App\Http\Controllers\LoreAdminController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', [WikiController::class, 'home'])->name('wiki.home');
Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.index');
Route::get('/wiki/{slug}', [WikiController::class, 'show'])->name('wiki.show');
Route::get('/timeline', [WikiController::class, 'timeline'])->name('wiki.timeline');


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('entries', LoreAdminController::class)->except(['show']);
        Route::post('entries/{entry}/relations', [LoreAdminController::class, 'storeRelation'])
            ->name('entries.relations.store');
        Route::delete('relations/{relation}', [LoreAdminController::class, 'destroyRelation'])
            ->name('relations.destroy');
    });
Route::get('/wiki/search-json', [WikiController::class, 'searchJson'])->name('wiki.search.json');
Route::get('/wiki/pulse', [WikiController::class, 'latestPulse'])->name('wiki.pulse');

require __DIR__.'/auth.php';
