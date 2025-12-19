<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'item_name',
        'price',
        'quantity',
        'note'
    ];

    // Order item milik satu order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke menu (opsional)
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
