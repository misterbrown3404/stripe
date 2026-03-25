<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Streak extends Model
{
    use \App\Traits\HasUserRestriction;
    protected $fillable = ['user_id', 'current_streak', 'longest_streak', 'last_log_date'];
}
