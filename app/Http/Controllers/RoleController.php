<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Http\Resources\RoleResource;
use App\Services\RoleServices;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    //DEPENDENCY INJECTION
    private RoleServices $roleServices;

    public function __construct(RoleServices $roleServices)
    {
        $this->roleServices = $roleServices;
    }

    public function index(){
        $fields = ['id','name'];
        $roles = $this->roleServices->getAll($fields);
        return response()->json(RoleResource::collection($roles));
        // collection digunakan ketika mau mengambil data secara banyak untuk ditampilkan
    }

    public function show(int $id){
        $fields = ['id','name'];
        $role = $this->roleServices->getById($id, $fields);
        return response()->json(new RoleResource($role));
    }

    public function store(RoleRequest $request){
        $role = $this->roleServices->create($request->validated());
        return response()->json(new RoleResource($role), 201);
    }

    public function update(RoleRequest $request, int $id){
        $role = $this->roleServices->update($id, $request->validated());
        return response()->json(new RoleResource($role));
    }

     public function destroy($id)
    {
        $this->roleServices->delete($id);

        return response()->json([
            'message' => 'Role berhasil dihapus.'
        ], 200);
    }

}
