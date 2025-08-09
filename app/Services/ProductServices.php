<?php 

namespace App\Services;

use App\Repositories\ProductRepositories;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductServices{

    private ProductRepositories $productRepositories;

    public function __construct(ProductRepositories $productRepositories)
    {
        $this->productRepositories = $productRepositories;
    }

    public function getAll(array $fields){
        return $this->productRepositories->getAll($fields);
    }

    public function getById(int $id, array $fields){
        return $this->productRepositories->getById($id, $fields ?? ['*']);
    }

    public function create(array $data){
        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
           $data['thumbnail'] = $this->uploadPhoto($data['thumbnail']);
        }
        return $this->productRepositories->create($data);
    }

      public function update(int $id, array $data){
        $fields = ['*'];
        $product = $this->productRepositories->getById($id, $fields);

        if(isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile){
            if(!empty($product->thumbnail)){
                $this->deletePhoto($product->thumbnail);
            }
            $data['thumbnail'] = $this->uploadPhoto($data['thumbnail']);
        }
        return $this->productRepositories->update($id,$data);
    }

    public function delete(int $id){
    $fields = ['*'];
    $product = $this->productRepositories->getById($id, $fields);

    if ($product->thumbnail){
        $this->deletePhoto($product->thumbnail);
    }
    $this->productRepositories->delete($id);
    }


    private function uploadPhoto(UploadedFile $photo){
        return $photo->store('products','public');
    }

      private function deletePhoto(string $photoPath){
        $relativePath = 'products/' . basename($photoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }
}



?>