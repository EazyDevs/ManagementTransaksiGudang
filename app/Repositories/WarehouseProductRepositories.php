<?php 

namespace App\Repositories;

use App\Models\WarehouseProduct;
use Illuminate\Validation\ValidationException;

class WarehouseProductRepositories{

    //Method ini berfungsi mencari apakah ada barang di database yang sesuai dengan apa yang kita mau
    public function getByWarehouseAndProduct(int $warehouseId, int $productId): ?WarehouseProduct //typehinting
    {
        return WarehouseProduct::where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->first();
    }

    public function updateStock(int $warehouseId, int $productId, int $stock): WarehouseProduct
    {
        $warehouseProduct = $this->getByWarehouseAndProduct($warehouseId,$productId);
        if(!$warehouseProduct){
            throw ValidationException::withMessages([
                'product_id' => ['Product not found with this Warehouse']
            ]);
        }
        $warehouseProduct->update(['stock'=>$stock]);
        return $warehouseProduct;
    }

}

?>