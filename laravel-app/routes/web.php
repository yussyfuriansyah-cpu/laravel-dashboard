<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('feedback.index', [
        'laserIds' => config('lasers.ids', []),
    ]);
})->name('feedback.index');
