<?php 

namespace App\Services;

use App\Models\Warehouse;
use App\Repositories\WarehouseRepositories;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class WarehouseServices{

    private WarehouseRepositories $warehouseRepositories;

    public function __construct(WarehouseRepositories $warehouseRepositories)
    {
        $this->warehouseRepositories = $warehouseRepositories;
    }

    public function getAll(array $fields){
        return $this->warehouseRepositories->getAll($fields);
    }

    public function getById(int $id,array $fields){
        return $this->warehouseRepositories->getById($id, $fields ?? ['*']);
    }

    public function create(array $data){
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile){
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }

        return $this->warehouseRepositories->create($data);
    }

    public function update(int $id, array $data){
        $fields = ['*'];
        $warehouse = $this->warehouseRepositories->getById($id, $fields);

        if(isset($data['photo']) && $data['photo'] instanceof UploadedFile){
            if(!empty($warehouse->photo)){
                $this->deletePhoto($warehouse->photo);
            }
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }
        return $this->warehouseRepositories->update($id,$data);
    }

public function attachProduct(int $warehouseId, int $productId, int $stock){
   //Mencari dlu datanya sesuai ID
    $warehouse = $this->warehouseRepositories->getById($warehouseId, ['id']);

    $warehouse->products()->syncWithoutDetaching([
        $productId => ['stock' => $stock]
    ]);
}

public function delete(int $id){
    $fields = ['*'];
    $warehouse = $this->warehouseRepositories->getById($id, $fields);

    if ($warehouse->photo){
        $this->deletePhoto($warehouse->photo);
    }
    $this->warehouseRepositories->delete($id);
}

public function detachProduct(int $warehouseId, int $productId){
    $warehouse = $this->warehouseRepositories->getById($warehouseId,['id']);
    $warehouse->products()->detach($productId);
}

public function updateProductStock(int $warehouseId, int $productId, int $stock){
    $warehouse = $this->warehouseRepositories->getById($warehouseId, ['id']);

    $warehouse->products()->updateExistingPivot($productId, [
        'stock' => $stock,
    ]);
    return $warehouse->products()->where('product_id', $productId)->first();
}



    private function uploadPhoto(UploadedFile $photo){
        return $photo->store('warehouses','public');
    }

      private function deletePhoto(string $photoPath){
        $relativePath = 'warehouses/' . basename($photoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }
}

?>