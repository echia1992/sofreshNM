<?php

namespace App\Services\public;

use App\Models\Complaint;

class PublicService {

    function __construct(
        Complaint $complaint
    ){
        $this->complaint = $complaint;
    }

    function addComplain($data): Complaint{
        try {
            return $this->complaint->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    
}