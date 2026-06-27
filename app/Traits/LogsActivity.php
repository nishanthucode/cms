<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    protected function logActivity(string $action, string $module, int|null $recordId = null, array $old = [], array $new = []): void
    {
        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => $action,   // created | updated | deleted
            'module'     => $module,   // e.g. BlogPost, Product
            'record_id'  => $recordId,
            'old_values' => $old ?: null,
            'new_values' => $new ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}
