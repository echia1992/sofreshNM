<?php

namespace App\Services\public;

use App\Models\Complaint;
use App\Models\OrderDetails;
use Illuminate\Support\Facades\DB;

class PublicService
{
    private $complaint;

    public function __construct(Complaint $complaint) {
        $this->complaint = $complaint;
    }

    public function addComplain($data): Complaint {
        try {
            return $this->complaint->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function favoriteProducts(){
       return OrderDetails::select(DB::raw('product_id, count(product_id) as product_count'))
            ->whereNotNull('product_id')
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('product_count', 'desc')
            ->limit(12)
            ->get();
    }
}
