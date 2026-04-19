<?php

namespace Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    
    public $timestamps = ["created_at"];

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'before_snapshot',
        'after_snapshot'
    ];

    /**
     * Cast snapshot sang array để dễ dàng so sánh (Diff) dữ liệu
     */
    protected $casts = [
        'before_snapshot' => 'array',
        'after_snapshot'  => 'array',
    ];

    /**
     * Biết ai là người thực hiện hành động
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

?>

