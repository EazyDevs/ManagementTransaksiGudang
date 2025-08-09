<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\TransactionProduct;

class TransactionRepositories{

    public function getAll(array $fields){
        return Transaction::select($fields)
        ->with(['transactionProducts.product.category', 'merchant.keeper'])
        ->latest()->paginate(50);
    }

    public function getById(int $id, array $fields){
        return Transaction::select($fields)
        ->with(['transactionProducts.product.category', 'merchant.keeper'])
        ->findOrFail($id);
    }

    public function create(array $data){
        return Transaction::create($data);
    }

    public function update(int $id, array $data){
        $transaction = Transaction::findOrFail($id);
        $transaction->uodate($data);
        return $transaction;
    }

    public function delete(int $id){
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
    }

    public function createTransactionProducts(int $transactionId, array $products){
        foreach ($products as $product) {
            $subTotal = $product['quantity'] * $product['price'];

            TransactionProduct::create([
                'transaction_id' => $transactionId,
                'product_id' => $product['product_id'],
                'quantity' => $product['quantity'],
                'price' => $product['price'],
                'sub_total' => $subTotal,
            ]);
        }
    }

   public function getTransactionByMerchant(int $merchant_id){
        return Transaction::where('merchant_id', $merchant_id)
        ->select(['*'])
        ->with(['merchant','transactionProducts.product.category'])
        ->latest()
        ->paginate(10);
    }
    






}

?>