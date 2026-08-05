<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Bắt buộc phải có dòng này:
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    // Tên hàm phải là products (có chữ s)
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}