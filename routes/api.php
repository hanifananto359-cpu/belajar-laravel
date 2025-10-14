<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Endpoint untuk cek status server
Route::get('/health', fn() => response()->json(['status' => 'ok']));

// Resource route untuk CRUD todos
Route::apiResource('todos', TodoController::class);

