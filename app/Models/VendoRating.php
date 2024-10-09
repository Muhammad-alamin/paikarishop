<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendoRating extends Model
{
    use HasFactory;

    public function customer(){
        return $this->belongsTo(User::class,'customer_id');
    }

    public function users(){
        return $this->belongsTo(User::class,'vendor_id');
    }
}
