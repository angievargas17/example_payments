<?php

namespace App\Services\PaymentsService; 

class PaymentsService
{
    public function processPayment($method, $amount)
    {
        return [
            'status' => 'success',
            'transaction_id' => uniqid('tx_')
        ];
    }
}   