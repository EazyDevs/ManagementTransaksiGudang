<?php 

namespace App\Services;

use App\Models\Merchant;
use App\Repositories\MerchantProductRepositories;
use App\Repositories\MerchantRepositories;
use App\Repositories\WarehouseProductRepositories;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MerchantProductService{

    private MerchantRepositories $merchantRepositories;
    private MerchantProductRepositories $merchantProductRepositories;
    private WarehouseProductRepositories $warehouseProductRepositories;

    public function __construct(
        MerchantRepositories $merchantRepositories,
        MerchantProductRepositories $merchantProductRepositories,
        WarehouseProductRepositories $warehouseProductRepositories )
    {
      $this->merchantRepositories = $merchantRepositories;  
      $this->merchantProductRepositories = $merchantProductRepositories;
      $this->warehouseProductRepositories = $warehouseProductRepositories;
    }

public function assignProductToMerchant(array $data){

    return DB::transaction(function () use ($data) {
        
        $warehouseProduct = $this->warehouseProductRepositories->getByWarehouseAndProduct(
            $data['warehouse_id'],
            $data['product_id']
        ); 

        if (!$warehouseProduct || $warehouseProduct->stock < $data['stock']) {
            throw ValidationException::withMessages([
                'stock' => ['Persediaan barang di gudang kurang dari yang dibutuhkan']
            ]);
        }

        $existingProduct = $this->merchantProductRepositories->getByMerchantAndProduct(
            $data['merchant_id'],
            $data['product_id']
        );

        if ($existingProduct) {
            throw ValidationException::withMessages([
                'product' => ['Product already exists in this merchant']
            ]);
        }

        //Kurangi STOCK produk tersebut pada warehouse terkait
        $this->warehouseProductRepositories->updateStock(
            $data['warehouse_id'],
            $data['product_id'],
            $warehouseProduct->stock - $data['stock']
        );

        return $this->merchantProductRepositories->create([
            'warehouse_id' => $data['warehouse_id'],
            'merchant_id' => $data['merchant_id'],
            'product_id' => $data['product_id'],
            'stock' => $data['stock']
        ]);
    });
}


public function updateStock(int $merchantId, int $productId, int $newStock, int $warehouseId){

    return DB::transaction(function() use ($merchantId, $productId, $newStock, $warehouseId) {

        $existing = $this->merchantProductRepositories->getByMerchantAndProduct($merchantId, $productId);

        if (!$existing) {
            throw ValidationException::withMessages([
                'product' => ['Product not Assigned to This Merchant']
            ]);
        }

        if(!$warehouseId){
            throw ValidationException::withMessages([
                'warehouse_id' => ['Warehouse ID is required when increasing stock']
            ]);
        }

        // Stok Produk tersebut yang ada di merchant
        $currentStock = $existing->stock;

        // JIKA STOCK LEBIH
        if($newStock > $currentStock){
            $diff = $newStock - $currentStock;
            // 500 - 300
            // 200 stoknya

            $warehouseProduct = $this->warehouseProductRepositories->getByWarehouseAndProduct($warehouseId, $productId);

            if(!$warehouseProduct || $warehouseProduct->stock < $diff){
                throw ValidationException::withMessages([
                    'stock' => ['Insufficient stock in Warehouse']
                ]);
            }
            $this->warehouseProductRepositories->updateStock(
                $warehouseId,
                $productId,
                $warehouseProduct->stock - $diff
            );

        }

        // JIKA STOCK KURANG
        if($newStock < $currentStock){
              $diff = $currentStock - $newStock;
        

            $warehouseProduct = $this->warehouseProductRepositories->getByWarehouseAndProduct($warehouseId, $productId);

            if(!$warehouseProduct){
                throw ValidationException::withMessages([
                    'warehouse' => ['Product not found in Warehouse']
                ]);
            }
            $this->warehouseProductRepositories->updateStock(
                $warehouseId,
                $productId,
                $warehouseProduct->stock + $diff
            );
        }
        //JIKA STOCK NYA SAMA
            return $this->merchantProductRepositories->updateStock($merchantId, $productId, $newStock);

    });
}



public function removeProductFromMerchant(int $merchantId, int $productId){
    // $merchant = Merchant::findOrFail($merchantId);

    $merchant = $this->merchantRepositories->getById($merchantId, $fields ?? ['*']); 

    if (!$merchant) {
        throw ValidationException::withMessages([
            'product' => ['Merchant Not Found!']
        ]);
    }

    $exists = $this->merchantProductRepositories->getByMerchantAndProduct($merchantId,$productId);

    if (!$exists) {
        throw ValidationException::withMessages([
            'product' => ['Product not assigned to this merchant']
        ]);
    $merchant->products()->detach($productId);
    }
}


}
?>