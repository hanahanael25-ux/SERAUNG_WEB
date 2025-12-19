<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'menu_id',
        'item_name',
        'price',
        'quantity',
        'note'
    ];

    // Cart item milik 1 cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // Cart item dimiliki satu menu (opsional)
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
