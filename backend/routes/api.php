<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CategoriaController;

Route::prefix('v1')->name('v1.')->group(function () {

    Route::apiResource('categorias', CategoriaController::class)->only(['index', 'show']);
    Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);
    
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/productos', [ProductoController::class, 'index']);     
    Route::get('/productos/{id}', [ProductoController::class, 'show']); 
    Route::delete('productos/{id}', [ProductoController::class, 'destroy']);

    Route::apiResource('categorias', CategoriaController::class);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        
        Route::post('/productos', [ProductoController::class, 'store']); 
        Route::post('/pedidos', [PedidoController::class, 'store']);
        Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
        
    
        Route::apiResource('productos', ProductoController::class)->except(['index', 'show', 'destroy']);
        Route::apiResource('categorias', CategoriaController::class)->except(['index', 'show']);
    });
});

Route::prefix('v2')->name('v2.')->group(function () {

    Route::get('/productos', [App\Http\Controllers\Api\V2\ProductoController::class, 'index']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('productos', App\Http\Controllers\Api\V2\ProductoController::class)->except(['index']);
    });
});