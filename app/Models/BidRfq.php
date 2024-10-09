<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidRfq extends Model
{
    use HasFactory;

    protected $fillable = [
        'rfq_id', 'rfq_customer_id', 'rfq_vendor_id', 'rfq_pro_id',
    ];

    public function rfq()
    {
        return $this->belongsTo(Rfq::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'rfq_customer_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'rfq_vendor_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'rfq_pro_id');
    }
}
