<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table(name: 'payments',key: null)]
class payment extends Model
{
    public $timestamps = false;
    protected $fillable = ['orderID', 'yookassaPaymentID', 'status', 'amount'];

    public function order() {
        return $this->belongsTo(order::class, 'orderID', 'orderID');
    }
}
