<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'categories', key: 'categoryID')]
class category extends Model
{
    public const CREATED_AT = 'CreatedAt';
    public const UPDATED_AT = 'UpdatedAt';

    protected $guarded = ['categoryID', 'createdAt', 'updatedAt'];
}
