<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'price_single',
        'price_wholesale',
        'brand',
        'weight',
        'type',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
{
    return $this->hasMany(ProductImage::class);
}

}
