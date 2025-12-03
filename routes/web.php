<?php

use App\Http\Controllers\CatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

Route::get(
  '/cats',
  function () {
    echo "itt az összes macska";
  }
)->name("cats.index");

Route::get(
  '/macskak',
  [CatController::class, "welcome"]
);

Route::resource('/cats', CatController::class);
