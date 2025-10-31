<?php

use App\Http\Controllers\MoviesController;
use Illuminate\Support\Facades\Route;

Route::get('/',[MoviesController::class,'index'])->name('movies.index');
Route::get('/movie/{movie}',[MoviesController::class,'show'])->name('movies.show');

// Route::get('/', function () {
//     return view('index');
// });
// Route::get('/show', function () {
//     return view('show');
// });
