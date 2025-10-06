<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Importa todos tus controladores
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\NewsArticleController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS (No requieren autenticación) ---
// Cualquiera puede ver programas, noticias, la grilla y los ajustes públicos.

Route::get('/programs', [ProgramController::class, 'index']);
Route::get('/programs/{program}', [ProgramController::class, 'show']);

Route::get('/news', [NewsArticleController::class, 'index']);
Route::get('/news/{newsArticle}', [NewsArticleController::class, 'show']);

Route::get('/schedule', [ScheduleController::class, 'index']);

// Endpoint para obtener ajustes específicos como 'NOW_PLAYING_INFO' o 'YOUTUBE_LIVE_URL'
Route::get('/settings/{key}', [SettingController::class, 'show']);


// --- RUTAS DE AUTENTICACIÓN ---
// Para que el administrador inicie y cierre sesión.

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);
});

Route::get('/ping', function() {
    return response()->json(['pong' => true]);
});



// --- RUTAS DE ADMINISTRACIÓN (Protegidas con JWT) ---
// Solo un usuario autenticado (el admin) puede acceder a estas rutas.

Route::middleware('auth:api')->prefix('admin')->group(function () {
    // CRUD completo para Programas
    Route::apiResource('/programs', ProgramController::class)->except(['index', 'show']);

    // CRUD completo para Noticias
    Route::apiResource('/news', NewsArticleController::class)->except(['index', 'show']);
    
    // CRUD completo para la Grilla
    Route::apiResource('/schedule', ScheduleController::class)->except(['index']);

    // Ruta para actualizar los ajustes
    Route::post('/settings', [SettingController::class, 'update']);
});