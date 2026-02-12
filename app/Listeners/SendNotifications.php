<?php

namespace App\Listeners;

use App\Events\Notifications;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendNotifications implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Notifications $event): void
    {
        Log::info('Notificación de pago enviada', [
            'method' => $event->method,
            'transaction_id' => $event->transactionId,
            'amount' => $event->amount,
        ]);
    }
}
