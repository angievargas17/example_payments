<?php
namespace App\Values;

use App\Strategies\PaymentMethods\CreditCard;
use App\Strategies\PaymentMethods\DebitCard;
use App\Strategies\PaymentMethods\Pse;

class PaymentsMethodValues
{

    const METHODS = [
        'CREDIT_CARD' => CreditCard::class,
        'DEBIT_CARD' => DebitCard::class,
        'PSE' => Pse::class,
    ];

}

