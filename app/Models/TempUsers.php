<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempUsers extends Model
{
    protected $table = "temp_users";

    protected $fillable = [
        'name',
        'email',
        'password'
    ];
}
