<?php

use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileUploadController;


Route::view('/', 'index')->name('home-blogs');

Route::get('/', [PostController::class, 'home'])->name('home-blogs');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');


Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('blogs', PostController::class);
});

Route::get('test', [PostController::class, 'test'])->name('test');

require __DIR__.'/auth.php';



