<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'goodsAttributes', key: null)]
class goodAttributes extends Model
{
    public $timestamps = false;

    public function goods() {
        return $this->belongsTo(good::class, 'goodID', 'goodID');
    }

    public function attribute() {
        return $this->belongsTo(attributes::class, 'attributeID', 'attributeID');
    }
}
