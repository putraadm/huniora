<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::public.home')->name('home');
Route::livewire('/kamar/{room:slug}', 'pages::public.room-detail')->name('public.rooms.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('/users', 'pages::users')->name('users');
    Route::livewire('/room-types', 'pages::room-types')->name('room-types');
    Route::livewire('/facilities', 'pages::facilities')->name('facilities');
    Route::livewire('/rooms', 'pages::rooms')->name('rooms');
});

require __DIR__.'/settings.php';
