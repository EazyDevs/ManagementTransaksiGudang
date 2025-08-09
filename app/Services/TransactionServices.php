<?php 
// TRANSACTION YG AKAN DILAKUKAN KEEPER
namespace App\Services;

use App\Repositories\MerchantProductRepositories;
use App\Repositories\MerchantRepositories;
use App\Repositories\ProductRepositories;
use App\Repositories\TransactionRepositories;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionServices{
    
    private TransactionRepositories $transactionRepositories;
    private MerchantProductRepositories $merchantProductRepositories;
    private ProductRepositories $productRepositories;
    private MerchantRepositories $merchantRepositories;

    public function __construct(
        TransactionRepositories $transactionRepositories,
        MerchantProductRepositories $merchantProductRepositories,
        ProductRepositories $productRepositories,
        MerchantRepositories $merchantRepositories
    ) {
        $this->transactionRepositories = $transactionRepositories;
        $this->merchantProductRepositories = $merchantProductRepositories;
        $this->productRepositories = $productRepositories;
        $this->merchantRepositories = $merchantRepositories;
    }

    public function getAll(array $fields){
        return $this->transactionRepositories->getAll($fields);
    }

    public function getTransactionById(int $id, array $fields){
        $transaction = $this->transactionRepositories->getById($id, $fields ?? ['*']);
        if (!$transaction) {
            throw ValidationException::withMessages([
                'transaction_id' => ['Transaction not Found']
            ]);
        }
        return $transaction;
    }

    public function getTransactionByMerchant(int $merchantId){
        return $this->transactionRepositories->getTransactionByMerchant($merchantId);
    }


    public function createTransaction(array $data){
        return DB::transaction(function () use ($data){
            
            $merchant = $this->merchantRepositories->getById($data['merchant_id'], ['id', 'keeper_id']);
       
        if (!$merchant) {
            throw ValidationException::withMessages([
                'merchant_id' => ['Merchant not Found.']
            ]);
        }

        if(Auth::id() !== $merchant->keeper_id){
            throw ValidationException::withMessages([
                'authorization' => ['Unauthorization: You can only process transaction for your assigned merchant']
            ]);
        }
        $products = [
            // ada produk 1,2 dan seterusnya
        ];
        $subTotal = 0;

        foreach($data['products'] as $productData){

            $merchantProduct = $this->merchantProductRepositories->getByMerchantAndProduct(
                $data['merchant_id'],
                $productData['product_id']
            );

            if(!$merchantProduct || $merchantProduct->stock < $productData['quantity']){
                throw ValidationException::withMessages([
                    'stock' => ["Insufficient stock for product ID: " . $productData['product_id']]
                ]);
            }

            $product = $this->productRepositories->getById($productData['product_id'], ['price']);

            if(!$product){
                throw ValidationException::withMessages([
                    'product_id' => ["Product ID {$productData['product_id']} not found."]
                ]);
            }

            $price = $product->price;
            $productSubTotal = $productData['quantity'] * $price;
            $subTotal += $productSubTotal;

            $products[] = [
                'transaction_id' => null, // sementara kosong, akan diisi nanti
                'product_id' => $productData['product_id'],
                'quantity' => $productData['quantity'],
                'price' => $price,
                'sub_total' => $productSubTotal,
            ];

            $newStock = max(0, $merchantProduct->stock - $productData['quantity']);

            $this->merchantProductRepositories->updateStock(
                $data['merchant_id'],
                $productData['product_id'],
                $newStock
            );
        }
            $taxTotal = $subTotal * 0.1;
            $grandTotal = $subTotal + $taxTotal;

            $transaction = $this->transactionRepositories->create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'merchant_id' => $data['merchant_id'],
                'sub_total' => $subTotal,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
            ]);
            $this->transactionRepositories->createTransactionProducts($transaction->id, $products);

            return $transaction->fresh();

        });


    }


}

?>