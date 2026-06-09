<?php

use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


Route::post('/test-bizarre', function() {
    return 'ça marche';
});


// 1. Les routes publiques (sans connexion)
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

// 2. Les routes privées (nécessitent d'être connecté)
Route::middleware('auth:web')->group(function () {
    
    // Récupérer l'utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Déconnexion
    Route::post('/logout', [AuthApiController::class, 'logout']);
    
});