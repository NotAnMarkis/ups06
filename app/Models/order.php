<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'orderID')]
class order extends Model
{
    protected $fillable = [
        'userID',
        'status',
        'takeVariant',
    ];
    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $guarded = ['createdAt', 'updatedAt'];

    /** Человекочитаемые подписи статусов. В БД статусы остаются на английском. */
    public const STATUS_LABELS = [
        'Canceled'         => 'Отменён',
        'WaitPay'          => 'Ожидает оплаты',
        'Prepair'          => 'Подготовка',
        'ReadyForTake'     => 'Готов к получению',
        'ReadyForDelivery' => 'Готов к доставке',
        'InDelivery'       => 'В доставке',
        'Completed'        => 'Завершён',
    ];

    public function items() {
        return $this->hasMany(ordersitem::class, 'orderID', 'orderID');
    }

    public function payment() {
        return $this->hasOne(payment::class, 'orderID', 'orderID');
    }

    public function user() {
        return $this->belongsTo(user::class, 'userID', 'userID');
    }

    public function getTotalAttribute(): float {
        return (float) $this->items->sum(fn($i) => $i->amount * $i->price);
    }

    public function statusLabel(): string {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /** Линейка этапов (без Canceled) в зависимости от способа получения. */
    public function stageFlow(): array {
        return $this->takeVariant === 'delivery'
            ? ['WaitPay', 'Prepair', 'ReadyForDelivery', 'InDelivery', 'Completed']
            : ['WaitPay', 'Prepair', 'ReadyForTake', 'Completed'];
    }

    /** Следующий статус в линейке, либо null если последний или вне линейки. */
    public function nextStatus(): ?string {
        $flow = $this->stageFlow();
        $idx = array_search($this->status, $flow, true);
        if ($idx === false || $idx === count($flow) - 1) {
            return null;
        }
        return $flow[$idx + 1];
    }
}
