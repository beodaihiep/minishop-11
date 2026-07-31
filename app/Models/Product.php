<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Phải khai báo đủ các cột, đặc biệt là khóa ngoại và sku
    protected $fillable = ['category_id', 'sku', 'name', 'price', 'qty', 'description'];
}