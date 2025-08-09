<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductServices;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private ProductServices $productService;

    public function __construct(ProductServices $productServices)
    {
        $this->productService = $productServices;
    }

    public function index(){
        $fields = ['id','name','thumbnail','about','price','category_id'];
        $products = $this->productService->getAll($fields);
        return response()->json(ProductResource::collection($products));
    }

    public function show(int $id){
        try {
            $fields = ['id','name','thumbnail','about','price','category_id'];
            $product = $this->productService->getById($id, $fields);
            return response()->json(new ProductResource($product));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Product not Found',
            ], 404);
        }
    }

    public function store(ProductRequest $request){
        $product = $this->productService->create($request->validated());
        return response()->json(new ProductResource($product), 201);
    }

    public function update(ProductRequest $request, int $id){
        try {
            $product = $this->productService->update($id, $request->validated());
            return response()->json(new ProductResource($product));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Product no Found',
            ], 404);
        }
    }

     public function destroy(int $id){
        try {
            $this->productService->delete($id);
            return response()->json([
                'message' => 'Product deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }
    }
}
