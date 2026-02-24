<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_stock_transfer_via_api()
    {
        // 1. Setup
        $user = User::factory()->create();
        $source = Warehouse::create(['name' => 'Source', 'location' => 'L1']);
        $dest = Warehouse::create(['name' => 'Dest', 'location' => 'L2']);
        $item = InventoryItem::create(['name' => 'Item', 'sku' => 'SKU1', 'price' => 100]);

        Stock::create([
            'warehouse_id' => $source->id,
            'inventory_item_id' => $item->id,
            'quantity' => 100
        ]);

        // 2. Execute
        $response = $this->actingAs($user)
            ->postJson('/api/stock-transfers', [
                'source_warehouse_id' => $source->id,
                'destination_warehouse_id' => $dest->id,
                'inventory_item_id' => $item->id,
                'quantity' => 30,
            ]);

        // 3. Assert
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Stock transferred successfully.'
            ]);

        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $source->id,
            'inventory_item_id' => $item->id,
            'quantity' => 70
        ]);

        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $dest->id,
            'inventory_item_id' => $item->id,
            'quantity' => 30
        ]);

        $this->assertDatabaseHas('stock_transfers', [
            'source_warehouse_id' => $source->id,
            'destination_warehouse_id' => $dest->id,
            'inventory_item_id' => $item->id,
            'quantity' => 30,
            'transferred_by' => $user->id
        ]);
    }
}
