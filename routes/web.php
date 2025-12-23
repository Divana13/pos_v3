<?php

use App\Livewire\Dashboard;
use App\Livewire\StaffManager;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', Dashboard::class)->name('dashboard');

Route::get('/staff', StaffManager::class)->name('staff');