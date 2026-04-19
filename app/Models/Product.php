<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Tambahkan ini agar Laravel mengizinkan input data ke kolom ini
    protected $fillable = ['name', 'category', 'price_r', 'price_l', 'price_j'];
}
