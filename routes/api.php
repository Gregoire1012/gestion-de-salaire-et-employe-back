<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\Api\EmployeController;
use App\Http\Controllers\Api\SalaireController;
use App\Http\Controllers\Api\ContratController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\PosteController;


Route::prefix('v1')->group(function () {
    Route::get('employes', [EmployeController::class, 'index']);
    Route::post('employes', [EmployeController::class, 'store']);
    Route::put('employes/{id}', [EmployeController::class, 'update']);
    Route::delete('employes/{id}', [EmployeController::class, 'destroy']);

    Route::get('/salaires', [SalaireController::class, 'index']);
    Route::post('/salaires', [SalaireController::class, 'store']);
    Route::delete('salaires/{id}', [SalaireController::class, 'destroy']);


    // Departments
    Route::get('departments', [DepartmentController::class, 'index']);
    Route::post('departments', [DepartmentController::class, 'store']);
    Route::put('departments/{id}', [DepartmentController::class, 'update']);
    Route::patch('departments/{id}/toggle', [DepartmentController::class, 'toggle']);
    Route::delete('departments/{id}', [DepartmentController::class, 'destroy']);

    // Postes
    Route::get('postes', [PosteController::class, 'index']);
    Route::post('postes', [PosteController::class, 'store']);
    Route::put('postes/{id}', [PosteController::class, 'update']);
    Route::delete('postes/{id}', [PosteController::class, 'destroy']);
    Route::patch('postes/{id}/activate', [PosteController::class, 'activate']);
    Route::patch('postes/{id}/deactivate', [PosteController::class, 'deactivate']);

    // Cotrats
    Route::get('/contrats', [ContratController::class, 'index']);
    Route::post('/contrats', [ContratController::class, 'store']);
    Route::put('/contrats/{id}', [ContratController::class, 'update']);
    Route::delete('/contrats/{id}', [ContratController::class, 'destroy']);
    Route::patch('/contrats/{id}/activate', [ContratController::class, 'activate']);
    Route::patch('/contrats/{id}/deactivate', [ContratController::class, 'deactivate']);
    Route::patch('/contrats/{id}/toggle', [ContratController::class, 'toggle']);

    // Auth
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);

    Route::middleware('auth:api')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
    });
});

