<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use \App\Traits\HasUserRestriction;
    protected $fillable = ['user_id', 'date', 'task_text', 'proof_url', 'note', 'points_earned'];
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
