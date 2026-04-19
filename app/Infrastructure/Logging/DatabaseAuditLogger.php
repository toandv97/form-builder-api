<?php

namespace Infrastructure\Logging;

use Illuminate\Support\Facades\Auth;

use Infrastructure\Persistence\Models\AuditLogModel;

class DatabaseAuditLogger
{
    public function log(
        string $action,
        string $entityType,
        int $entityId,
        ?array $before = null,
        ?array $after = null
    ): void {
        AuditLogModel::create([
            'actor'         => Auth::id(), // ID người thực hiện
            'action'          => $action,    // 'create', 'update', 'delete', 'submit'
            'entity_type'     => $entityType, // 'Form', 'Submission', 'Field'
            'entity_id'       => $entityId,
            'before_snapshot' => $before,     // Dữ liệu cũ (JSON)
            'after_snapshot'  => $after,      // Dữ liệu mới (JSON)
        ]);
    }
}

?>
