<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('html.index');
});
Route::get('/test', function () {
    return view('html.index');
})->name('test');


Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/create-user', function () {
    return view('users-crud.create');
})->name('add.user');
Route::get('/view-users', function () {
    return view('users-crud.index');
})->name('view.users');
Route::get('/update-user', function () {
    return view('users-crud.edit');
})->name('update.user');
Route::get('/delete-user', function () {
    return view('users-crud.delete');
})->name('delete.user');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
