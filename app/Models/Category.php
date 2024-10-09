<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    use HasFactory;

    public function subCategory()
    {
        return $this->hasMany(ParentSubCategory::class, 'parent_category_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
