<?php

namespace Tests\Feature;

use App\Events\LowStockDetected;
use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_event_is_dispatched()
    {
        // 1. Setup
        Event::fake();
        $user = User::factory()->create();
        $source = Warehouse::create(['name' => 'Source', 'location' => 'L1']);
        $dest = Warehouse::create(['name' => 'Dest', 'location' => 'L2']);
        $item = InventoryItem::create(['name' => 'Item', 'sku' => 'SKU1', 'price' => 100]);

        // Start with 15, threshold is 10. Transfer 6, leaving 9.
        Stock::create([
            'warehouse_id' => $source->id,
            'inventory_item_id' => $item->id,
            'quantity' => 15
        ]);

        $service = new StockTransferService();

        // 2. Execute
        $service->transfer($source->id, $dest->id, $item->id, 6, $user->id);

        // 3. Assert
        Event::assertDispatched(LowStockDetected::class, function ($event) use ($source, $item) {
            return $event->stock->warehouse_id === $source->id &&
                $event->stock->inventory_item_id === $item->id &&
                $event->stock->quantity === 9;
        });
    }
}
