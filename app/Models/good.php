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
}
