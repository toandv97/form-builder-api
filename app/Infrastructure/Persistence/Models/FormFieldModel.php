<?php

namespace Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class FormFieldModel extends Model
{
    protected $table = 'form_fields';

    protected $fillable = [
        'form_id',
        'label',
        'alias',
        'placeholder',
        'type',
        'required',
        'default_value',
        'validation_rules',
        'additional_settings',
        'conditional_logic',
        'order',
        'created_by',
        'updated_by'
    ];

    /**
     * Tự động ép kiểu JSON từ DB sang Array và ngược lại
     */
    protected $casts = [
        'required'            => 'boolean',
        'validation_rules'    => 'array', // min, max, regex...
        'additional_settings' => 'array', // options cho select, placeholder...
        'conditional_logic'   => 'array', // logic ẩn/hiện field
        'order'               => 'integer',
    ];

    /**
     * Quan hệ ngược lại với Form
     */
    public function form(): BelongsTo
    {
        return $this->belongsTo(FormModel::class, 'form_id');
    }

    /**
     * Quan hệ với người tạo/cập nhật
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

?>
