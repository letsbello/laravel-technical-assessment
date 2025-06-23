<?php

use App\Livewire\Actors;
use Illuminate\Support\Facades\Route;

Route::get('/', Actors::class)->name('actors');

require __DIR__.'/auth.php';
