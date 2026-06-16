<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table(key: null)]
class payment extends Model
{
    public function orders() {
        return $this->belongsTo(Order::class, 'orderID', 'orderID');
    }
}
