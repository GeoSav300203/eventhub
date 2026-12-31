<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\GuestsController;
use App\Http\Controllers\RegistrationsController;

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


//Event Routes
Route::get('/events', [EventsController::class, 'index'])->name('events.index');

Route::get('/events/create', [EventsController::class, 'create'])->name('events.create');

Route::post('/events', [EventsController::class, 'store'])->name('events.store');

Route::get('/events/{event}', [EventsController::class, 'show'])->name('events.show');

Route::get('/events/{event}/edit', [EventsController::class, 'edit'])->name('events.edit');

Route::put('/events/{event}', [EventsController::class, 'update'])->name('events.update');

Route::delete('/events/{event}', [EventsController::class, 'destroy'])->name('events.destroy');
//Event Routes End

//Guest Routes

Route::get('/guests', [GuestsController::class, 'index'])->name('guests.index');

Route::get('/guests/create', [GuestsController::class, 'create'])->name('guests.create');

Route::post('/guests', [GuestsController::class, 'store'])->name('guests.store');

Route::get('/guests/{guest}', [GuestsController::class, 'show'])->name('guests.show');

Route::get('/guests/{guest}/edit', [GuestsController::class, 'edit'])->name('guests.edit');

Route::put('/guests/{guest}', [GuestsController::class, 'update'])->name('guests.update');

Route::delete('/guests/{guest}', [GuestsController::class, 'destroy'])->name('guests.destroy');
//Guest Routes End

//Registrations Routes
Route::get('/registrations', [RegistrationsController::class, 'index'])->name('registrations.index');

Route::get('/registrations/create', [RegistrationsController::class, 'create'])->name('registrations.create');

Route::post('/registrations', [RegistrationsController::class, 'store'])->name('registrations.store');

Route::get('/registrations/{registration}', [RegistrationsController::class, 'show'])->name('registrations.show');

Route::get('/registrations/{registration}/edit', [RegistrationsController::class, 'edit'])->name('registrations.edit');

Route::put('/registrations/{registration}', [RegistrationsController::class, 'update'])->name('registrations.update');

Route::delete('/registrations/{registration}', [RegistrationsController::class, 'destroy'])->name('registrations.destroy');
//Registrations Routes End