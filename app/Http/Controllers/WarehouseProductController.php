<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseProductRequest;
use App\Http\Requests\WarehouseProductUpdateRequest;
use App\Services\WarehouseServices;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WarehouseProductController extends Controller
{
    //
    private WarehouseServices $warehouseServices;

    public function __construct(WarehouseServices $warehouseServices)
    {
        $this->warehouseServices = $warehouseServices;
    }

    public function attach(Request $request, int $warehouseId): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock' => 'required|integer|min:1',
        ]);

        $this->warehouseServices->attachProduct(
            $warehouseId,
            $request->input('product_id'),
            $request->input('stock')
        );
        return response()->json(['message' => 'Product attached successfully']);
    }

    public function detach(int $warehouseId, int $productId){
        $this->warehouseServices->detachProduct($warehouseId, $productId);
        return response()->json(['message' => 'Product detach successfully']);
    }

    public function update(WarehouseProductUpdateRequest $request, int $warehouseId, int $productId): JsonResponse
    {
        $warehouseProduct = $this->warehouseServices->updateProductStock(
            $warehouseId,
            $productId,
            $request->validated()['stock']
        );
        return response()->json([
            'message' => 'Stock update successfully',
            'data' => $warehouseProduct,
        ]);
    }
}
