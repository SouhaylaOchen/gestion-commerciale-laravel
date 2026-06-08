<?php

namespace App\Observers;

use App\Models\User;
use App\Helpers\Audit;

class UserObserver
{
    public function created(User $user): void
    {
        Audit::log('CREATE', 'User', $user->id,
            'Utilisateur créé: ' . $user->email);
    }

    public function updated(User $user): void
    {
        Audit::log('UPDATE', 'User', $user->id,
            'Utilisateur modifié: ' . $user->email);
    }

    public function deleted(User $user): void
    {
        Audit::log('DELETE', 'User', $user->id,
            'Utilisateur supprimé: ' . $user->email);
    }
}