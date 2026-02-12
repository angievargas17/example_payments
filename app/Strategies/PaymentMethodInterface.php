<?php
namespace App\Strategies;

interface PaymentMethodInterface
{
    public function getMethod($amount);
}