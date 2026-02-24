<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;

class InventoryController extends Controller
{
    #[OA\Get(
        path: '/api/inventory',
        summary: 'List all inventory with filters',
        tags: ['Inventory'],
        security: [['apiAuth' => []]]
    )]
    #[OA\Parameter(name: 'warehouse_id', in: 'query', schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'item_name', in: 'query', schema: new OA\Schema(type: 'string'))]
    #[OA\Parameter(name: 'sku', in: 'query', schema: new OA\Schema(type: 'string'))]
    #[OA\Parameter(name: 'price_min', in: 'query', schema: new OA\Schema(type: 'number'))]
    #[OA\Parameter(name: 'price_max', in: 'query', schema: new OA\Schema(type: 'number'))]
    #[OA\Response(response: 200, description: 'Successful operation')]
    public function index(Request $request)
    {
        $query = Stock::with(['warehouse', 'inventoryItem']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('item_name') || $request->filled('sku') || $request->filled('price_min') || $request->filled('price_max')) {
            $query->whereHas('inventoryItem', function ($q) use ($request) {
                if ($request->filled('item_name')) {
                    $q->where('name', 'like', '%' . $request->item_name . '%');
                }
                if ($request->filled('sku')) {
                    $q->where('sku', 'like', '%' . $request->sku . '%');
                }
                if ($request->filled('price_min')) {
                    $q->where('price', '>=', $request->price_min);
                }
                if ($request->filled('price_max')) {
                    $q->where('price', '<=', $request->price_max);
                }
            });
        }

        $inventory = $query->paginate($request->get('per_page', 15));

        return $this->jsonResponse(true, $inventory, 'Inventory retrieved successfully.');
    }

    #[OA\Get(
        path: '/api/warehouses/{id}/inventory',
        summary: 'Get inventory for a specific warehouse',
        tags: ['Inventory'],
        security: [['apiAuth' => []]]
    )]
    #[OA\PathParameter(name: 'id', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Successful operation')]
    public function warehouseInventory(int $id)
    {
        $cacheKey = "warehouse_{$id}_inventory";

        $inventory = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($id) {
            return Warehouse::findOrFail($id)->stocks()->with('inventoryItem')->get();
        });

        return $this->jsonResponse(true, $inventory, 'Warehouse inventory retrieved successfully.');
    }
}
