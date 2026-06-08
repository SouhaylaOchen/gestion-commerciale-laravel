<?php

namespace App\Observers;

use App\Models\Order;
use App\Helpers\Audit;

class OrderObserver
{
    public function created(Order $order): void
    {
        Audit::log('CREATE', 'Order', $order->id,
            'Commande créée: ' . $order->reference .
            ' — Client: ' . ($order->client->name ?? '?') .
            ' — Total: ' . $order->total_amount . ' MAD');
    }

    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            Audit::log('UPDATE', 'Order', $order->id,
                'Statut commande ' . $order->reference .
                ' changé: ' . $order->getOriginal('status') .
                ' → ' . $order->status);
        } else {
            Audit::log('UPDATE', 'Order', $order->id,
                'Commande modifiée: ' . $order->reference);
        }
    }

    public function deleted(Order $order): void
    {
        Audit::log('DELETE', 'Order', $order->id,
            'Commande supprimée: ' . $order->reference);
    }
}