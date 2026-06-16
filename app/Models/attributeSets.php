<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'attributesSets', key: null)]
class attributeSets extends Model
{
    public function category() {
        return $this->belongsTo(Category::class, 'categoryID', 'categoryID');
    }

    public function attributes() {
        return $this->belongsTo(attributes::class, 'attributeID', 'attributeID');
    }
}
