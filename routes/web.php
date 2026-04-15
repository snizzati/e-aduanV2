<?php

use App\Livewire\Complaints\Create;
use App\Livewire\Complaints\Edit;
use App\Livewire\Complaints\Index;
use App\Livewire\Complaints\Show;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('complaints', Index::class)->name('complaints.index');
    Route::livewire('complaints/create', Create::class)->name('complaints.create');
    Route::livewire('complaints/{complaint}', Show::class)->name('complaints.show');
    Route::livewire('complaints/{complaint}/edit', Edit::class)->name('complaints.edit');
});

require __DIR__.'/settings.php';
