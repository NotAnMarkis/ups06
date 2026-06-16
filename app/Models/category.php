<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'categories', key: 'categoryID')]
class category extends Model
{
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $guarded = ['categoryID', 'createdAt', 'updatedAt'];

    public function goods() {
        return $this->hasMany(good::class, 'categoryID', 'categoryID');
    }

    public function attributesSets() {
        return $this->HasMany(attributeSets::class, 'categoryID', 'categoryID');
    }
}
