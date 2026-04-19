<?php

namespace Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

class FormVersionModel extends Model
{
    protected $table = 'form_versions';

    protected $fillable = ['form_id', 'version', 'schema_snapshot', 'created_by'];

    // Schema_snapshot được cast tự động sang array để dễ xử lý
    protected $casts = [
        'schema_snapshot' => 'array',
    ];
}
