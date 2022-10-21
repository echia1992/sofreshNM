<?php


namespace App\Services\User;

use App\Models\CheckOut;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckOutService {

    function __construct(
        CheckOut $checkOut,
        CourierService $courierService
    )
    {
        $this->checkOut = $checkOut;
        $this->courierService = $courierService;
    }

    function createCheckOut($data){
        try {
            $check_out_data = collect($data);
            $user = Auth::user();
            $check_out_data->each(function($check_out, $key) use($user){
                Log::info($check_out);
                return;
                $items = (object)$check_out;
                Log::info($items->store_id);
            //   $user->checkOuts()->createMany($check_out);
            });
            // return $user->checkOuts;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
    
}