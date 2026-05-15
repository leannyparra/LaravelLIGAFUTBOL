<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PresidentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GoalController;

Route::get('/prueba-presidente', [PresidentController::class, 'pruebas']);
Route::get('/prueba-equipo', [TeamController::class, 'pruebas']);
Route::get('/prueba-jugador', [PlayerController::class, 'pruebas']);
Route::get('/prueba-partido', [GameController::class, 'pruebas']);
Route::get('/prueba-gol', [GoalController::class, 'pruebas']);