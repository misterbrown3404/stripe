<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialConnection extends Model
{
    use \App\Traits\HasUserRestriction;
    protected $fillable = ['user_id', 'platform', 'access_token', 'username'];
}
