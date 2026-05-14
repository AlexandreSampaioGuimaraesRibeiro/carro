<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\carrosController;
use App\Http\Controllers\aluguelController;

//  Login 
Route::get('/', function () {
    return redirect()->route('login.index');
});

Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// Dashboard 
Route::get('/dashboard', [carrosController::class, 'index'])->name('dashboard.index');

//  Carros 
Route::post('/carros',               [carrosController::class, 'store'])  ->name('carros.store');
Route::put('/carros/{carros}',       [carrosController::class, 'update']) ->name('carros.update');
Route::delete('/carros/{carros}',    [carrosController::class, 'destroy'])->name('carros.destroy');

// Aluguéis
Route::get('/aluguel',               [aluguelController::class, 'index']) ->name('aluguel.index');
Route::post('/aluguel',              [aluguelController::class, 'store']) ->name('aluguel.store');

// Rota para concluir o aluguel (libera o carro)
Route::patch('/aluguel/{aluguel}/concluir', [aluguelController::class, 'concluir'])
     ->name('aluguel.concluir');

Route::delete('/aluguel/{aluguel}',  [aluguelController::class, 'destroy'])->name('aluguel.destroy');