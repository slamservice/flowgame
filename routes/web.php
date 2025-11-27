<?php

use App\Livewire\GamePlay;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/game/{game}', GamePlay::class)->name('game.play');
