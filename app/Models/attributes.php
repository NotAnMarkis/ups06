<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(name: 'allAttributes', key: 'attributeID')]
class attributes extends Model
{
    protected $primaryKey = 'attributeID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['identifier', 'name', 'type'];

    /** Базовые типы атрибутов и их отображаемые названия. */
    public const BASE_TYPES = [
        'string'  => 'Строка',
        'number'  => 'Целое число',
        'float'   => 'Число',
        'boolean' => 'Да/Нет',
        'list'    => 'Список',
    ];

    public function attributesSets() {
        return $this->HasMany(attributeSets::class, 'attributeID', 'attributeID');
    }

    public function goodsAttributes() {
        return $this->HasMany(goodAttributes::class, 'attributeID', 'attributeID');
    }

    public function baseType(): string {
        return str_starts_with((string) $this->type, 'list:') ? 'list' : (string) $this->type;
    }

    public function options(): array {
        if (!str_starts_with((string) $this->type, 'list:')) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', substr((string) $this->type, 5))), fn ($v) => $v !== ''));
    }

    public static function encodeType(string $base, ?string $list = null): string {
        if ($base === 'list') {
            $vals = array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $list)), fn ($v) => $v !== '')));
            return 'list:' . implode(',', $vals);
        }
        return $base;
    }
}
