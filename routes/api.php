<?php
use App\Http\Controllers\Api\SaleController;

Route::get('/sales', [SaleController::class, 'index']);
Route::post('/create-sales', [SaleController::class, 'store']);