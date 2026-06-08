<?php

namespace App\Observers;

use App\Models\Client;
use App\Helpers\Audit;

class ClientObserver
{
    public function created(Client $client): void
    {
        Audit::log('CREATE', 'Client', $client->id,
            'Client ajouté: ' . $client->name);
    }

    public function updated(Client $client): void
    {
        Audit::log('UPDATE', 'Client', $client->id,
            'Client modifié: ' . $client->name);
    }

    public function deleted(Client $client): void
    {
        Audit::log('DELETE', 'Client', $client->id,
            'Client supprimé: ' . $client->name);
    }
}