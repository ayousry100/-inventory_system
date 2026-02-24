<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InventoryItemController;
use App\Http\Controllers\Api\StockTransferController;
use App\Http\Controllers\Api\WarehouseController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/warehouses/{id}/inventory', [InventoryController::class, 'warehouseInventory']);

    // Stock Transfers
    Route::post('/stock-transfers', [StockTransferController::class, 'store']);

    // CRUD
    Route::apiResource('warehouses', WarehouseController::class);
    Route::apiResource('inventory-items', InventoryItemController::class);
});
