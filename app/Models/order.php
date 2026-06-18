<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'orderID')]
class order extends Model
{
    protected $fillable = [
        'userID',
        'status',
        'takeVariant',
    ];
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';
    public mixed $total;

    protected $guarded = ['createdAt', 'updatedAt'];

    public function items() {
        return $this->hasMany(ordersitem::class, 'orderID', 'orderID');
    }

    public function payment() {
        return $this->hasOne(payment::class, 'orderID', 'orderID');
    }

    public function user() {
        return $this->belongsTo(user::class, 'userID', 'userID');
    }

    public function getTotalAttribute(): float {
        return (float) $this->items->sum(fn($i) => $i->amount * $i->price);
    }
}
