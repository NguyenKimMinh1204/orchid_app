<?php

use Illuminate\Support\Facades\Route;
use App\Orchid\Screens\FileUploadScreen;
Route::get('/', function () {
    return view('welcome');
});
Route::screen('upload', FileUploadScreen::class)->name('platform.upload');