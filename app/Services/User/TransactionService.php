<?php

namespace App\Services\User;

use App\Models\Transaction;
use Throwable;

class TransactionService
{
    protected $transaction;

    public function __construct(Transaction $transaction) {
        $this->transaction = $transaction;
    }

    public function addTransaction($user, $data) {
        try {
            return $user->transactions()->create($data);
        } catch (Throwable $th) {
            throw $th;
        }
    }

    public function checkTransactionByReference($reference) {
        try {
            return $this->transaction->where('reference', $reference)
                        ->where('status', Transaction::PENDING)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
