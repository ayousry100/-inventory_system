<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransferStockRequest;
use App\Services\StockTransferService;
use Exception;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;

class StockTransferController extends Controller
{
    protected $transferService;

    public function __construct(StockTransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    #[OA\Post(
        path: '/api/stock-transfers',
        summary: 'Transfer stock between warehouses',
        tags: ['Stock Transfers'],
        security: [['apiAuth' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['source_warehouse_id', 'destination_warehouse_id', 'inventory_item_id', 'quantity'],
            properties: [
                new OA\Property(property: 'source_warehouse_id', type: 'integer'),
                new OA\Property(property: 'destination_warehouse_id', type: 'integer'),
                new OA\Property(property: 'inventory_item_id', type: 'integer'),
                new OA\Property(property: 'quantity', type: 'integer')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Transfer created')]
    #[OA\Response(response: 400, description: 'Bad request')]
    public function store(TransferStockRequest $request)
    {
        try {
            $transfer = $this->transferService->transfer(
                $request->source_warehouse_id,
                $request->destination_warehouse_id,
                $request->inventory_item_id,
                $request->quantity,
                $request->user()->id
            );

            // Invalidate cache for both warehouses
            Cache::forget("warehouse_{$request->source_warehouse_id}_inventory");
            Cache::forget("warehouse_{$request->destination_warehouse_id}_inventory");

            return $this->jsonResponse(true, $transfer, 'Stock transferred successfully.', 201);
        } catch (Exception $e) {
            return $this->jsonResponse(false, [], $e->getMessage(), 400);
        }
    }
}
