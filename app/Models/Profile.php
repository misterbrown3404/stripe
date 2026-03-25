<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use \App\Traits\HasUserRestriction;
    protected $fillable = ['user_id', 'username', 'role', 'avatar_url', 'shame_mode', 'auto_post'];
}
