<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'full_name',
        'username',
        'email',
        'phone',
        'address',
        'gender',
        'password',
        'profile_photo',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
    ];
}