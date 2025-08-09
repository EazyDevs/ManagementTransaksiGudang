<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRoleRequest;
use App\Services\UserRoleServices;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    //
    private UserRoleServices $userRoleServices;

    public function __construct(UserRoleServices $userRoleServices)
    {
        $this->userRoleServices = $userRoleServices;
    }

    public function assignRole(UserRoleRequest $request){
        $user = $this->userRoleServices->assignRole(
            $request->validated()['user_id'],
            $request->validated()['role_id']
        );
        return response()->json([
            'message' => 'Role Assigned Successfully',
            'data' => $user
        ]);
    }

    public function removeRole(UserRoleRequest $request){
        $user = $this->userRoleServices->removeRole(
            $request->validated()['user_id'],
            $request->validated()['role_id']
        );
        return response()->json([
            'message' => 'Role removed Successfully',
            'data' => $user
        ]);
    }

    public function listUserRoles(int $userId){
        try {
            $roles = $this->userRoleServices->listUserRole($userId);
            return response()->json([
                'user_id' => $userId,
                'roles' => $roles
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User nor Found'
            ], 404);
        }
    }
}
