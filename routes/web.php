<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\EventController;
Route::get('events/{id}/export', [EventController::class, 'export'])->name('events.participants.export');
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
Route::get('/events/{event}/pdf', [EventController::class, 'generatePdf'])->name('events.pdf');
Route::resource('/events',App\Http\Controllers\EventController::class);
Route::resource('/participants',App\Http\Controllers\ParticipantController::class);
Route::resource('/speakers',App\Http\Controllers\SpeakerController::class);


Route::get('/dashboard', function () {
    return redirect('/events');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
