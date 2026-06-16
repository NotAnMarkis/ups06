<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Table(name: 'bin', key: null)]
class cart extends Model
{
    public function good() {
        return $this->belongsTo(good::class, 'goodID', 'goodID');
    }

    public function user() {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
}
