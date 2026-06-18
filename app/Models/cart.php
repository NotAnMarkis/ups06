<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'bin', key: null)]
class cart extends Model
{
    public $timestamps = false;
    protected $fillable = ['goodID', 'userID', 'amount'];

    public function good() {
        return $this->belongsTo(good::class, 'goodID', 'goodID');
    }

    public function user() {
        return $this->belongsTo(user::class, 'userID', 'userID');
    }
}
