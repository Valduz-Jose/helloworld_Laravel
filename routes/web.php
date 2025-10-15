<?php

use Illuminate\Support\Facades\Route;

Route::view('/','landing.index')->name('inddex');
Route::view('/about','landing.about')->name('about');
// Route::get()
// Route::post()
// Route::put()
// Route::delete()
// Route::patch()
