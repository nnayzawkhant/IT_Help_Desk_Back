<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

require __DIR__.'/auth.php';

// Simple Blade UI for Helpdesk
Route::get('/helpdesk/employees', function () {
    return view('helpdesk.employees.index');
})->name('helpdesk.employees');

Route::get('/helpdesk/tickets', function () {
    return view('helpdesk.tickets.index');
})->name('helpdesk.tickets');

Route::get('/helpdesk/tickets/{id}', function ($id) {
    return view('helpdesk.tickets.show', ['id' => $id]);
})->name('helpdesk.tickets.show');

// // Ensure API routes are loaded even if RouteServiceProvider is missing
// if (file_exists(__DIR__ . '/api.php')) {
//     require __DIR__ . '/api.php';
// }
