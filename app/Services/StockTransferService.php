<?php

namespace App\Services;

use App\Models\Stock;
use App\Models\StockTransfer;
use App\Events\LowStockDetected;
use Illuminate\Support\Facades\DB;
use Exception;

class StockTransferService
{
    /**
     * Transfer stock between warehouses.
     *
     * @param int $sourceWarehouseId
     * @param int $destinationWarehouseId
     * @param int $inventoryItemId
     * @param int $quantity
     * @param int $userId
     * @return StockTransfer
     * @throws Exception
     */
    public function transfer(int $sourceWarehouseId, int $destinationWarehouseId, int $inventoryItemId, int $quantity, int $userId): StockTransfer
    {
        return DB::transaction(function () use ($sourceWarehouseId, $destinationWarehouseId, $inventoryItemId, $quantity, $userId) {
            // 1. Get source stock
            $sourceStock = Stock::where('warehouse_id', $sourceWarehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->lockForUpdate()
                ->first();

            if (!$sourceStock || $sourceStock->quantity < $quantity) {
                throw new Exception("Insufficient stock in source warehouse.");
            }

            // 2. Deduct from source
            $sourceStock->decrement('quantity', $quantity);

            // 3. Add to destination
            $destinationStock = Stock::firstOrCreate(
                ['warehouse_id' => $destinationWarehouseId, 'inventory_item_id' => $inventoryItemId],
                ['quantity' => 0]
            );
            $destinationStock->increment('quantity', $quantity);

            // 4. Create transfer record
            $transfer = StockTransfer::create([
                'source_warehouse_id' => $sourceWarehouseId,
                'destination_warehouse_id' => $destinationWarehouseId,
                'inventory_item_id' => $inventoryItemId,
                'quantity' => $quantity,
                'transferred_by' => $userId,
            ]);

            // 5. Trigger Low Stock Event if applicable
            $threshold = config('inventory.low_stock_threshold', 10);
            if ($sourceStock->fresh()->quantity < $threshold) {
                event(new LowStockDetected($sourceStock));
            }

            return $transfer;
        });
    }
}
