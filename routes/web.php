<?php

use App\Livewire\Actors;
use App\Livewire\StarWarsPeople;
use Illuminate\Support\Facades\Route;

Route::get('/', Actors::class)->name('actors');

Route::get('/swapi', StarWarsPeople::class)->name('starwars-people');

require __DIR__.'/auth.php';
