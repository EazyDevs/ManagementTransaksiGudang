<?php 
namespace App\Services;

use App\Repositories\UserRoleRepositories;

class UserRoleServices{

    private UserRoleRepositories $userRoleRepositories;

    public function __construct(UserRoleRepositories $userRoleRepositories)
    {
        $this->userRoleRepositories = $userRoleRepositories;
    }

    public function assignRole(int $userId, int $roleId){
        return $this->userRoleRepositories->assignRoleToUser($userId, $roleId);
    }

    public function removeRole(int $userId, int $roleId){
        return $this->userRoleRepositories->removeRoleFromUser($userId, $roleId);
    }

    public function listUserRole(int $userId){
        return $this->userRoleRepositories->getUserRoles($userId);
    }

}

?>