<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    // Kolom wajib disamakan dengan migration & seeder
    protected $fillable = ['name', 'price', 'category', 'image'];
}
