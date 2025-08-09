<?php 
namespace App\Services;

use App\Repositories\RoleRepositories;
use Illuminate\Support\Arr;

class RoleServices{
    //DEPENDENCY INJECTION
    private RoleRepositories $roleRepositories;
    
    public function __construct(RoleRepositories $roleRepositories)
    {
        $this->roleRepositories = $roleRepositories;
    }
    //DEPENDENCY INJECTION

    public function getAll(array $fields){
        return $this->roleRepositories->getAll($fields);
    }

    public function getById(int $id, array $fields){
        return $this->roleRepositories->getById($id, $fields ?? ['*']);
    }

    public function create(array $data){
        return $this->roleRepositories->create($data);
    }

    public function update(int $id, array $data){
        return $this->roleRepositories->update($id, $data);
    }

    public function delete(int $id){
        $this->roleRepositories->delete($id);
    }
}


?>