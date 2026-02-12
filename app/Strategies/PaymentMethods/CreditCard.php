<?php

namespace App\Strategies\PaymentMethods;
use App\Strategies\PaymentMethodInterface;
use App\Services\Payments\PaymentGatewayClient;

class CreditCard implements PaymentMethodInterface
{
    private $paymentGatewayClient;
    public function __construct()
    {
        $this->paymentGatewayClient = new PaymentGatewayClient();
    }
    /**
     * Metodo que realiza el pago simulado a traves de Tarjeta de Crédito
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
            "method" => 'CreditCard',
            "message" => 'Pago con Tarjeta de Crédito exitoso',
            "transactionId" => $response['transaction_id']
        ];
    }
}