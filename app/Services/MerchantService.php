<?php 
// Service bertugas menjalankan logika bisnis, 
// Yaitu bagaimana data diproses, divalidasi, 
// Atau dimanipulasi sebelum dikirim ke controller.
// Biasanya memanggil repository untuk mengambil data
namespace App\Services;

use App\Repositories\MerchantRepositories;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MerchantService{

    private MerchantRepositories $merchantRepositories;
   
    public function __construct(MerchantRepositories $merchantRepositories)
    {
        $this->merchantRepositories = $merchantRepositories;     
    }

    public function getAll(array $fields){
        return $this->merchantRepositories->getAll($fields);
    }

    public function getById(int $id, array $fields){
        return $this->merchantRepositories->getById($id,$fields ?? ['*']);
    } 

    public function create(array $data){
        if(isset($data['photo']) && $data['photo'] instanceof UploadedFile){
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }
        return $this->merchantRepositories->create($data);
    }

public function update(int $id, array $data){
    $fields = ['*'];
    $merchant = $this->merchantRepositories->getById($id,$fields);

    if(isset($data['photo']) && $data['photo'] instanceof UploadedFile){
        if(!empty($merchant->photo)){
            $this->deletePhoto($merchant->photo);
        }
        $data['photo'] = $this->uploadPhoto($data['photo']);
    }
    return $this->merchantRepositories->update($id,$data);
}

public function delete(int $id){
    $fields =['*'];
    $merchant = $this->merchantRepositories->getById($id, $fields);

    if($merchant->photo){
        $this->deletePhoto($merchant->photo);
    }

    $this->merchantRepositories->delete($id);
}

    public function getByKeeperId(int $keeperId){
        $fields = ['*'];
        return $this->merchantRepositories->geByKeeperId($keeperId,$fields);
    }


    private function uploadPhoto(UploadedFile $photo): string{
        return $photo->store('merchants', 'public');
    }

    private function deletePhoto(string $photoPath): void{
        $relativePath = 'merchants/' . basename($photoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }

}

?>