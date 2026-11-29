<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    public static function log(?int $userId, string $action, string $module, string $description): void
    {
        try {
            AuditLog::create([
                'user_id' => $userId,
                'action' => strtoupper($action),
                'module' => strtoupper($module),
                'description' => $description,
                'ip_address' => Request::ip() ?? '127.0.0.1',
                'user_agent' => substr(Request::userAgent() ?? 'System', 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail gracefully to avoid blocking the main user flow
        }
    }
}
