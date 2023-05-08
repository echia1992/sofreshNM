<?php

namespace App\Services\User;

use App\Models\Transaction;
use Throwable;

class TransactionService {

    protected $transaction;

    function __construct()
    {
        $this->transaction = new Transaction;
    }


    function addTransaction($user, $data){
        try {
            return $user->transactions()->create($data);
        } catch (Throwable $th) {
            throw $th;
        }
    }

    function checkTransactionByReference($reference){
        try {
            return $this->transaction->where('reference', $reference)
                        ->where('status', Transaction::PENDING)->first();

        } catch (\Throwable $th) {
            throw $th;
        }

    }
}