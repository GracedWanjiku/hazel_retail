<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\DB;
 
Route::get('/test-db', function () {
    try {
        $database = DB::connection()->getDatabaseName();
        return 'is connected to database: ' . $database;
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

use App\Http\Controllers\ProductController;
 
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);

use App\Http\Controllers\SalesController;
 
Route::get('/sales', [SalesController::class, 'index']);
Route::get('/sales/create', [SalesController::class, 'create']);
Route::post('/sales', [SalesController::class, 'store']);