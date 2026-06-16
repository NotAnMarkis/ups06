<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;


#[Table(key: 'userID')]
class user extends Model
{
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $guarded = ['userID', 'role', 'createdAt', 'updatedAt'];

    public function orders() {
        return $this->hasMany(Order::class, 'userID', 'userID');
    }

    public function bin() {
        return $this->hasMany(Cart::class, 'userID', 'userID');
    }
}
