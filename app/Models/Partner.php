<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Partner extends Authenticatable
{
    protected $table = 'partners';

    protected $fillable = ['name', 'email', 'customer_no'];

    protected $hidden = ['password', 'remember_token'];
}
