<?php

namespace Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionModel extends Model
{
    protected $table = 'submissions';

    protected $fillable = ['form_id', 'form_version_id', 'raw_data', 'processed_data', 'status'];

    protected $casts = [
        'raw_data' => 'array',
    ];
}
