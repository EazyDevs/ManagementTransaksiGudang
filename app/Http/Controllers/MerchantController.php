<?php
// Controller menangani permintaan dari client (API/HTTP request). 
// Ia bertugas memanggil service, menangani error, 
// dan mengembalikan response (biasanya dalam format JSON untuk API).
namespace App\Http\Controllers;

use App\Http\Requests\MerchantRequest;
use App\Http\Resources\MerchantResource;
use App\Services\MerchantService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    //
    private MerchantService $merchantService;

    public function __construct(MerchantService $merchantService)
    {
        $this->merchantService = $merchantService;
    }

    public function index(){
        $fields = ['*'];
        $merchants = $this->merchantService->getAll($fields ?: ['*']);
        return response()->json(MerchantResource::collection($merchants));
    }

    public function show(int $id){
        try {
            $fields = ['id','name','photo','keeper_id','phone'];
            $merchant = $this->merchantService->getById($id,$fields);
            return response()->json(new MerchantResource($merchant));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'merchant not found',
            ]);
        }
    }

// public function show($id) // Hilangkan tipe int
// {
//     $id = (int) $id; // Casting manual
//     try {
//         $fields = ['id','name','photo','keeper_id'];
//         $merchant = $this->merchantService->getById($id, $fields);
//         return response()->json(new MerchantResource($merchant));
//     } catch (ModelNotFoundException $e) {
//         return response()->json([
//             'message' => 'merchant not found',
//         ]);
//     }
// }

    public function store(MerchantRequest $request){
        $merchant = $this->merchantService->create($request->validated());
        return response()->json(new MerchantResource($merchant), 201);
    }

    public function update(MerchantRequest $request, int $id){
        try {
            $merchant = $this->merchantService->update($id, $request->validated());
            return response()->json(new MerchantResource($merchant));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'merchant not found',
            ], 404);
        }
    }

    public function destroy(int $id){
        try {
            $this->merchantService->delete($id);
            return response()->json([
                'message' => 'merchant deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'merchant not found'
            ], 404);
        }
    }

    public function getMyMerchantProfile(){
        $userId = Auth::id();
        if(!$userId){
            return response()->json([
                'message' => 'No auth Available'
            ], 404);
        }


        try {
            $merchant = $this->merchantService->getByKeeperId($userId);
            return response()->json(new MerchantResource($merchant));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Merchant not found for this user'
            ], 404);
        }
    }

}
