<?php

namespace App\Services\User;

use App\Models\Transaction;

class TransactionService {

    protected $transaction;

    function __construct()
    {
        $this->transaction = new Transaction;
    }


    function addTransaction($user, $data){
        try {
            return $user->transactions()->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}