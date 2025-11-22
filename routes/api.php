<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResultController;

// Rotas Públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rotas Protegidas (Precisa de Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Novas rotas do Quiz
    Route::get('/ranking', [ResultController::class, 'index']); // Buscar ranking
    Route::post('/results', [ResultController::class, 'store']); // Salvar resultado

    // Rota para pegar as perguntas
    Route::get('/questions', function() {
        return App\Models\Question::inRandomOrder()->limit(10)->get();
    });
});