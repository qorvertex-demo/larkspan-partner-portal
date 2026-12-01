<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A row of commerce.orders. The portal shows partners their order history from
 * here; it never writes it (orders go through order-service).
 */
class Order extends Model
{
    protected $connection = 'commerce';

    protected $table = 'commerce.orders';

    public $timestamps = false;

    protected $casts = [
        'total_cents' => 'integer',
        'placed_at' => 'datetime',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(OrderLine::class, 'order_id')->orderBy('line_no');
    }

    public function scopeForPartner(Builder $query, Partner $partner): Builder
    {
        return $query->where('customer_ref', $partner->customer_no)->orderByDesc('placed_at');
    }
}
