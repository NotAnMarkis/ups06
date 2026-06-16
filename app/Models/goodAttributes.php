<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'goodsAttributes', key: null)]
class goodAttributes extends Model
{
    public function goods() {
        return $this->belongsTo(Good::class, 'goodID', 'goodID');
    }

    public function attribute() {
        return $this->belongsTo(attributes::class, 'attributeID', 'attributeID');
    }
}
