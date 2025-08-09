<?php

// <!-- Controller fungsinya adalah
// akan menerima request dari
// routing dan akan menjalankan 
// method dari service maupun repository -->

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Services\WarehouseServices;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    private WarehouseServices $warehouseServices;

    public function __construct(WarehouseServices $warehouseServices)
    {
        $this->warehouseServices = $warehouseServices;
    }

    public function index(){
        $fields = ['id','name','photo','phone'];
        $warehouses = $this->warehouseServices->getAll($fields ?: ['*']);
        return response()->json(WarehouseResource::collection($warehouses));
    }

    public function show(int $id){
        try {
            $fields = ['id','name','photo','phone'];
            $warehouse = $this->warehouseServices->getById($id, $fields);
            return response()->json(new WarehouseResource($warehouse));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'warehouse not found',
            ], 404);
        }
    }

    //UNTUK BIKIN DATA BARU
    public function store(WarehouseRequest $request){
        $warehouse = $this->warehouseServices->create($request->validated());
        return response()->json(new WarehouseResource($warehouse), 201);
    }
    //

    //UNTUK UPDATE DATA LAMA
    public function update(WarehouseRequest $request, int $id){
        try {
            $warehouse = $this->warehouseServices->create($request->validated());
            return response()->json(new WarehouseResource($warehouse));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'warehouse not found',
            ], 404);
        }
    }
    //

    public function destroy(int $id){
        try {
            $this->warehouseServices->delete($id);
            return response()->json([
                'message' => 'warehouse deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'mmessage' => 'warehouse not found',
            ], 404);
        }
    }
}
