<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table(name: 'goodsInOrder', key: null)]
class ordersItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['orderID', 'goodID', 'amount', 'price'];

    public function orders() {
        return $this->belongsTo(order::class, 'orderID', 'orderID');
    }

    public function goods() {
        return $this->belongsTo(good::class, 'goodID', 'goodID');
    }
}
