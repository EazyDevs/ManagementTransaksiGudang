<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionServices;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    //
    private TransactionServices $transactionServices;

    public function __construct(TransactionServices $transactionServices)
    {
        $this->transactionServices = $transactionServices;
    }

    public function index(){
        $fields = ['*'];
        $transactions = $this->transactionServices->getAll($fields);
        return response()->json(TransactionResource::collection($transactions));
    }

    public function store(TransactionRequest $request){
        $transaction = $this->transactionServices->createTransaction($request->validated());

        return response()->json([
            'message' => 'Transaction recorded successfully',
            'data' => $transaction,
        ], 201);
    }

    public function show(int $id){
        try {
            $fields = ['*'];
            $transaction = $this->transactionServices->getTransactionById($id, $fields);
            return response()->json(new TransactionResource($transaction));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Transaction not Found',
            ], 404);
        }
    }

    public function getTransactionByMerchant(){
       $user = auth()->user();

       if (!$user) {
        return response()->json(['message' => 'No Auth Available'], 500);
       }

       if (!$user->merchant) {
        return response()->json(['message' => 'No Merchant Assigned'], 403);
       }

       $merchantId = $user->merchant->id;
       $transactions = $this->transactionServices->getTransactionByMerchant($merchantId);
       return response()->json($transactions);
    }


}
