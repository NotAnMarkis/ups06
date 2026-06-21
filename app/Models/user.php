<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Foundation\Auth\User as authUser;
use Illuminate\Notifications\Notifiable;


#[Table(name: 'user', key: 'userID')]
class user extends authUser
{
    use Notifiable;
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $guarded = ['userID', 'role', 'createdAt', 'updatedAt'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function orders() {
        return $this->hasMany(order::class, 'userID', 'userID');
    }

    public function bin() {
        return $this->hasMany(cart::class, 'userID', 'userID');
    }

    public function getFullNameAttribute(): string {
        return trim("{$this->surname} {$this->name} {$this->patronymic}");
    }
}
