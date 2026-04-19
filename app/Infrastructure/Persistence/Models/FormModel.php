<?php

namespace Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Infrastructure\Persistence\Models\Traits\UserTrackable;

class FormModel extends Model
{

    protected $table = 'forms';

    use UserTrackable;

    protected $fillable = ['title', 'description', 'status', 'current_version', 'created_by', 'updated_by'];

    public function fields(): HasMany
    {
        return $this->hasMany(FormFieldModel::class, 'form_id')->orderBy('order');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(FormVersionModel::class, 'form_id');
    }
}

?>
