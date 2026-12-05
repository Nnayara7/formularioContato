<?php

use App\Http\Controllers\ContactMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactMessageController::class, 'create'])->name('contact.create');

Route::post('/contato', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
