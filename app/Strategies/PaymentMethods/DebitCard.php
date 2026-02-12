<?php

namespace App\Strategies\PaymentMethods;
use App\Strategies\PaymentMethodInterface;
use App\Services\Payments\PaymentGatewayClient;

class DebitCard implements PaymentMethodInterface
{
     private $paymentGatewayClient;
    public function __construct()
    {
        $this->paymentGatewayClient = new PaymentGatewayClient();
    }
    /**
     * Metodo que realiza el pago simulado a traves de Tarjeta de Débito
     * @param float $amount
     * @return string
     */
    public function getMethod($amount)
    {
         // 1. Construir datos específicos de PSE
        $payload = [
            'amount' => $amount
        ];

        // 2. Llamar al gateway
        $response = $this->paymentGatewayClient->charge($payload);

        // 3. Interpretar respuesta
        return [
            "success" => true,
            "method" => 'DebitCard',
            "message" => 'Pago con Tarjeta de Débito exitoso',
            "transactionId" => $response['transaction_id']
        ];
    }
}