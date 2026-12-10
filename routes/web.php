<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Public/Welcome');
});

Route::get('/dashboard', function () {
    return Inertia::render('User/Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/fasilitas', function () {
    return Inertia::render('Public/Facilities');
})->name('facilities.index');

Route::get('/lapangan/{court}', function (string $court) {
    abort_unless(in_array($court, ['court-a', 'court-b', 'court-c', 'court-d', 'court-e', 'court-f'], true), 404);

    return Inertia::render('Public/CourtDetail', ['slug' => $court]);
})->name('courts.show');

Route::get('/admin', function () {
    return Inertia::render('Admin/Dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
