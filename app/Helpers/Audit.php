<?php

namespace App\Helpers;

use App\Models\AuditLog;

class Audit
{
    public static function log(string $action, string $model, $modelId = null, string $description = '')
    {
        AuditLog::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'model'       => $model,
            'model_id'    => $modelId,
            'description' => $description,
            'ip_address'  => request()->ip(),
        ]);
    }
}