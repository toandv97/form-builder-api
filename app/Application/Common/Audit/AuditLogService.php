<?php

namespace Application\Common\Audit;

use Infrastructure\Logging\DatabaseAuditLogger;

class AuditLogService
{
    public function __construct(
        private DatabaseAuditLogger $logger
    ) {}

    public function record(
        string $action,
        string $entityType,
        int $entityId,
        ?array $before = null,
        ?array $after = null
    ): void {
        // Thực hiện các logic bổ sung của tầng Application nếu cần
        // Ví dụ: Chỉ ghi log nếu hành động này nằm trong danh sách "nhạy cảm"

        $this->logger->log(
            action: $action,
            entityType: $entityType,
            entityId: $entityId,
            before: $before,
            after: $after
        );
    }

    /**
     * Helper dành riêng cho hành động cập nhật (Tự động so sánh thay đổi)
     */
    public function recordUpdate(string $entityType, $oldModel, $newModel): void
    {
        // Lấy ra các trường thực sự thay đổi để log cho gọn
        $after = $newModel->getChanges();
        $before = array_intersect_key($oldModel->getOriginal(), $after);

        if (!empty($after)) {
            $this->record('update', $entityType, $newModel->id, $before, $after);
        }
    }
}

?>
