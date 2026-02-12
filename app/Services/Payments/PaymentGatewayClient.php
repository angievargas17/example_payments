<?php

namespace App\Services\Payments;

class PaymentGatewayClient
{
    public function charge($amount)
    {
        // Simulación de una llamada a un gateway de pago externo
        return [
            'status' => 'success',
            'transaction_id' => uniqid('tx_')
        ];
    }
}

