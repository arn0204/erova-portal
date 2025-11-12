<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('layouts.bare'));

Route::middleware('auth')->group(function () {
    Route::get('account', AccountController::class)->name('account');
});
