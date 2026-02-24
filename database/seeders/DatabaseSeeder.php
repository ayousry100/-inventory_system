<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create warehouses
        $w1 = Warehouse::create(['name' => 'Main Warehouse', 'location' => 'New York']);
        $w2 = Warehouse::create(['name' => 'Secondary Warehouse', 'location' => 'Los Angeles']);

        // Create inventory items
        $i1 = InventoryItem::create(['name' => 'Laptop', 'sku' => 'LAP-001', 'price' => 1200.00]);
        $i2 = InventoryItem::create(['name' => 'Mouse', 'sku' => 'MOU-001', 'price' => 25.00]);

        // Seed stock
        Stock::create(['warehouse_id' => $w1->id, 'inventory_item_id' => $i1->id, 'quantity' => 50]);
        Stock::create(['warehouse_id' => $w1->id, 'inventory_item_id' => $i2->id, 'quantity' => 200]);
        Stock::create(['warehouse_id' => $w2->id, 'inventory_item_id' => $i1->id, 'quantity' => 10]);
    }
}
