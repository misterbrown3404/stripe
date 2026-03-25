<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasUserRestriction
{
    protected static function bootHasUserRestriction()
    {
        static::addGlobalScope('user_restriction', function (Builder $builder) {
            if (Auth::check()) {
                $user = Auth::user();
                // Admin bypass (assuming User ID 1 is admin for now)
                if ($user->id !== 1) {
                    $builder->where('user_id', $user->id);
                }
            } else {
                // If not logged in, they shouldn't see anything by default for restricted models
                $builder->whereRaw('1 = 0');
            }
        });
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check() && !$model->user_id) {
                $model->user_id = Auth::id();
            }
        });
    }
}
