<?php
use App\Http\Controllers\TableauBordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TacheController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('accueil');
});
Route::get('/', function () {
    return redirect()->route('tableau-bord');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::get('/tableau-bord', [TableauBordController::class, 'index'])
        ->name('tableau-bord');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/tableau-bord', [TableauBordController::class, 'index'])
        ->name('tableau-bord');

    Route::resource('clients', ClientController::class);
    Route::resource('projets', ProjetController::class);
    Route::resource('taches', TacheController::class);
});
require __DIR__.'/auth.php';
