<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InventoryItemController extends Controller
{
    #[OA\Get(
        path: '/api/inventory-items',
        summary: 'List all inventory items',
        tags: ['Inventory Items'],
        security: [['apiAuth' => []]]
    )]
    #[OA\Response(response: 200, description: 'Successful operation')]
    public function index()
    {
        return $this->jsonResponse(true, InventoryItem::all(), 'Inventory items retrieved successfully.');
    }

    #[OA\Post(
        path: '/api/inventory-items',
        summary: 'Create a new inventory item',
        tags: ['Inventory Items'],
        security: [['apiAuth' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'sku', 'price'],
            properties: [
                new OA\Property(property: 'name', type: 'string'),
                new OA\Property(property: 'sku', type: 'string'),
                new OA\Property(property: 'price', type: 'number')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Item created')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:inventory_items,sku',
            'price' => 'required|numeric|min:0',
        ]);

        $item = InventoryItem::create($validated);
        return $this->jsonResponse(true, $item, 'Inventory item created successfully.', 201);
    }
}
