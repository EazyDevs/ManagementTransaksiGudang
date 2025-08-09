<?php 
//REPOSITORIES BERFUNGSI MENGELOLA "komunikasi langsung dengan database"

namespace App\Repositories;

use App\Models\Merchant;

class MerchantRepositories{

    public function getAll(array $fields){
        return Merchant::select($fields)->with(['keeper','products'])->latest()->paginate(10);
    }

    public function getById(int $id, array $fields){
        return Merchant::select($fields)->with(['keeper','products.category'])->findOrFail($id);
    }

    public function create(array $data){
        return Merchant::create($data);
    }

    public function update(int $id, array $data){
        $merchant = Merchant::findOrFail($id);
        $merchant->update($data);
        return $merchant;
    }

    public function delete(int $id): void{
        $merchant = Merchant::findOrFail($id);
        $merchant->delete();
    }

    // $fields ini sebenarnya di atur di controller ($fields = ['*'])
    public function geByKeeperId(int $keeperId, array $fields){
        return Merchant::select($fields)
            ->where('keeper_id', $keeperId)
            ->with(['products.category', 'keeper'])
            ->firstOrFail();
    }
}

?>