<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(["name", "price_in_cents", "stock_quantity", "public_id"])]
class Merchandise extends Model
{
    use HasFactory;
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function casts()
    {
        return [
            'name' => 'string',
            'price_in_cents' => 'integer',
            'stock_quantity' => 'integer',
        ];
    }
}