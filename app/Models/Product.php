<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Bắt buộc phải có dòng này:
use Illuminate\Database\Eloquent\Relations\BelongsTo; 

class Product extends Model
{
    protected $fillable = ['category_id', 'sku', 'name', 'price', 'qty', 'description'];

    // Tên hàm phải là category (KHÔNG có chữ s)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}