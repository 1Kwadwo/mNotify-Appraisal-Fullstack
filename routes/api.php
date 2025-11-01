<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppraisalApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Authentication required for all API routes
Route::middleware('auth:sanctum')->group(function () {
    
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Appraisal API endpoints
    Route::prefix('appraisals')->group(function () {
        Route::get('/', [AppraisalApiController::class, 'index']);
        Route::post('/', [AppraisalApiController::class, 'store']);
        Route::get('/{id}', [AppraisalApiController::class, 'show']);
        Route::put('/{id}', [AppraisalApiController::class, 'update']);
        Route::delete('/{id}', [AppraisalApiController::class, 'destroy']);
        
        // Workflow actions
        Route::post('/{id}/submit', [AppraisalApiController::class, 'submit']);
        Route::post('/{id}/manager-approve', [AppraisalApiController::class, 'managerApprove']);
        Route::post('/{id}/hr-approve', [AppraisalApiController::class, 'hrApprove']);
    });
});

// Public authentication endpoints
Route::post('/login', [AppraisalApiController::class, 'login']);
Route::post('/logout', [AppraisalApiController::class, 'logout'])->middleware('auth:sanctum');