<?php

namespace App\Services\public;

use App\Models\Complaint;

class PublicService
{
    private $complaint;

    public function __construct()
    {
        $this->complaint = new Complaint;
    }

    public function addComplain($data): Complaint
    {
        try {
            return $this->complaint->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
