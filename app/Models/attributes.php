<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'allAttributes', key: null)]
class attributes extends Model
{
    public function attributesSets() {
        return $this->HasMany(attributeSets::class, 'attributeID', 'attributeID');
    }

    public function goodsAttributes() {
        return $this->HasMany(goodAttributes::class, 'attributeID', 'attributeID');
    }
}
