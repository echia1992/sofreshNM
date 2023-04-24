<?php

namespace App\Services\public;

use App\Models\Complaint;

class PublicService {

    private $complaint;
    function __construct()
    {
        $this->complaint = new Complaint;
    }

    function addComplain($data): Complaint{
        try {
            return $this->complaint->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    
}