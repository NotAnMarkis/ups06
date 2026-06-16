<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'manufactureID')]
class manufacture extends Model
{
    public const UPDATED_AT = 'updatedAt';
    public const CREATED_AT = 'createdAt';

    protected $guarded = ['manufactureID', 'createdAt', 'updatedAt'];

    public function goods() {
        return $this->hasMany(good::class, 'manufactureID', 'manufactureID');
    }
}
