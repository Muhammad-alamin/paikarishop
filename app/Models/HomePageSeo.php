<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePageSeo extends Model
{
    use HasFactory;

    protected $fillable = [
        'mainpage_seo_title',
        'mainpage_seo_keywords',
        'mainpage_seo_description',
    ];

}
