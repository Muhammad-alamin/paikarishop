<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Chatify\Traits\UUID;

class ChMessage extends Model
{
    use UUID;

    // Relationship with the sender (from_id)
    public function sender()
    {
        return $this->belongsTo(User::class, 'from_id');
    }

    // Relationship with the recipient (to_id)
    public function recipient()
    {
        return $this->belongsTo(User::class, 'to_id');
    }
}
