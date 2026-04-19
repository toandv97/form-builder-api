<?php

namespace Infrastructure\Persistence\Models\Traits;

use Illuminate\Support\Facades\Auth;

trait UserTrackable
{
    /**
     * Boot trait này cho Eloquent Model.
     * Laravel sẽ tự động gọi hàm boot{TraitName} khi Model khởi tạo.
     */
    protected static function bootUserTrackable()
    {
        static::creating(function ($model) {
            if (!$model->created_by && Auth::check()) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (!$model->updated_by && Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }
}

?>
