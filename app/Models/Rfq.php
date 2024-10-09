<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rfq extends Model
{
    use HasFactory;

    // Define the relationship with BidRfq
    public function bids()
    {
        return $this->hasMany(BidRfq::class, 'rfq_id', 'id');
    }
}
