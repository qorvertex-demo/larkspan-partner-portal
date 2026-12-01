<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A row of commerce.products, owned by commerce-db. Read-only here. */
class Product extends Model
{
    protected $connection = 'commerce';

    protected $table = 'commerce.products';

    protected $primaryKey = 'sku';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $casts = [
        'price_cents' => 'integer',
        'active' => 'boolean',
    ];

    public function scopeForSale(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /** Wholesale partners pay list less their discount; the discount is applied by order-service. */
    public function listPrice(): string
    {
        return number_format($this->price_cents / 100, 2);
    }
}
