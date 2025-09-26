<?php

use App\Http\Controllers\JogadorContrller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/jogador', [JogadorContrller::class, 'store']);
Route::get('/jogador', [JogadorContrller::class, 'index']);
Route::get('/jogador/{id}', [JogadorContrller::class, 'show']);
Route::put('/jogador', [JogadorContrller::class, 'update']);
Route::delete('/jogador/{id}', [JogadorContrller::class, 'delete']);