<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table(name: 'goodsInOrder', key: null)]
class ordersItem extends Model
{
    public function orders() {
        return $this->belongsTo(Order::class, 'orderID', 'orderID');
    }

    public function goods() {
        return $this->belongsTo(Good::class, 'goodsID', 'goodsID');
    }
}
