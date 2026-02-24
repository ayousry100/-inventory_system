<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\StockTransferService;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Exception;

class StockTransferUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_prevents_over_transfer()
    {
        // 1. Setup
        $w1 = Warehouse::create(['name' => 'W1', 'location' => 'L1']);
        $w2 = Warehouse::create(['name' => 'W2', 'location' => 'L2']);
        $item = InventoryItem::create(['name' => 'Item', 'sku' => 'I1', 'price' => 10]);
        $user = User::factory()->create();

        Stock::create([
            'warehouse_id' => $w1->id,
            'inventory_item_id' => $item->id,
            'quantity' => 50
        ]);

        $service = new StockTransferService();

        // 2. Execute & Assert
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Insufficient stock in source warehouse.");

        // Try to transfer 51 when only 50 available
        $service->transfer($w1->id, $w2->id, $item->id, 51, $user->id);
    }
}
