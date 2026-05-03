<?php
use Illuminate\Support\Facades\Route;

// Frontend uses
use App\Livewire\Frontend\Home;
use App\Livewire\Frontend\About;
use App\Livewire\Frontend\Contact;

// Frontend Routes
Route::get('/', function () {return view('livewire.pages.front.home');});
Route::get('/about', About::class);
Route::get('/contact', Contact::class);

//Backend uses
use App\Livewire\Backend\DashboardController;
use App\Livewire\Backend\UserController;

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'livewire.pages.backend.profile')
    ->middleware(['auth', 'verified'])
    ->name('profile');

Route::get('users', UserController::class)
    ->middleware(['auth', 'verified'])
    ->name('users');

require __DIR__.'/auth.php';