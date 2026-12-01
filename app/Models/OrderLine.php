<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderLine extends Model
{
    protected $connection = 'commerce';

    protected $table = 'commerce.order_lines';

    public $timestamps = false;
}
