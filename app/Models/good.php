<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'goodID')]
class good extends Model
{
    public const UPDATED_AT = 'updatedAt';
    public const CREATED_AT = 'createdAt';

    protected $guarded = ['goodID', 'createdAt', 'updatedAt'];
    protected $casts = [
        'price' => 'decimal:2',
        'onSale' => 'boolean',
    ];

    public function manufacture() {
        return $this->belongsTo(manufacture::class, 'manufactureID', 'manufactureID');
    }

    public function category() {
        return $this->belongsTo(category::class, 'categoryID', 'categoryID');
    }

    public function goodAttributes() {
        return $this->HasMany(goodAttributes::class, 'goodID', 'goodID');
    }

    public function ordersitem() {
        return $this->hasMany(ordersitem::class, 'goodID', 'goodID');
    }

    public function bin() {
        return $this->HasMany(cart::class, 'goodID', 'goodID');
    }
}
