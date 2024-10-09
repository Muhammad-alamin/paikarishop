<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(ParentSubCategory::class, 'sub_category_id');
    }

    public function attributes()
    {
        return $this->hasMany(Attributes::class);
    }

    public function priceRanges()
    {
        return $this->hasMany(ProductPriceRange::class);
    }
}
