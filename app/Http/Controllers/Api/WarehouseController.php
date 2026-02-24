<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WarehouseController extends Controller
{
    #[OA\Get(
        path: '/api/warehouses',
        summary: 'List all warehouses',
        tags: ['Warehouses'],
        security: [['apiAuth' => []]]
    )]
    #[OA\Response(response: 200, description: 'Successful operation')]
    public function index()
    {
        return $this->jsonResponse(true, Warehouse::all(), 'Warehouses retrieved successfully.');
    }

    #[OA\Post(
        path: '/api/warehouses',
        summary: 'Create a new warehouse',
        tags: ['Warehouses'],
        security: [['apiAuth' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'location'],
            properties: [
                new OA\Property(property: 'name', type: 'string'),
                new OA\Property(property: 'location', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Warehouse created')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        $warehouse = Warehouse::create($validated);
        return $this->jsonResponse(true, $warehouse, 'Warehouse created successfully.', 201);
    }
}
