<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\LivroFulanoController;

Route::resource('/livros', LivroController::class);

Route::get('/livro_fulanos',[LivroFulanoController::class, 'index']);

Route::get('/livro_fulanos/{isbn}',[LivroFulanoController::class, 'show']);
