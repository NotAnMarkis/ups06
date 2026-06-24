<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\order;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $statusCounts = order::select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        // В БД есть один промежуточный статус Prepair (обработка/сборка).
        // Завершённые (Completed) и отменённые (Canceled) на дашборде не показываем.
        $statuses = [
            ['WaitPay',          'Ожидают оплаты',      'yellow'],
            ['Prepair',          'В обработке / сборке', 'blue'],
            ['ReadyForTake',     'Готовы к выдаче',     'purple'],
            ['ReadyForDelivery', 'Готовы к доставке',   'orange'],
            ['InDelivery',       'В доставке',          'green'],
        ];

        $orderCards = [];
        foreach ($statuses as [$key, $label, $color]) {
            $orderCards[] = [
                'key'   => $key,
                'label' => $label,
                'color' => $color,
                'count' => (int) ($statusCounts[$key] ?? 0),
            ];
        }

        $now = Carbon::now();
        $revenue = [
            'today'     => $this->revenue($now->copy()->startOfDay()),
            'yesterday' => $this->revenue($now->copy()->subDay()->startOfDay(), $now->copy()->startOfDay()),
            'week'      => $this->revenue($now->copy()->startOfWeek()),
            'month'     => $this->revenue($now->copy()->startOfMonth()),
        ];

        $topGoods = DB::table('goodsInOrder as gio')
            ->join('orders as o', 'o.orderID', '=', 'gio.orderID')
            ->join('goods as g', 'g.goodID', '=', 'gio.goodID')
            ->whereNotIn('o.status', ['WaitPay', 'Canceled'])
            ->groupBy('gio.goodID', 'g.name', 'g.mainImage')
            ->select(
                'gio.goodID',
                'g.name',
                'g.mainImage',
                DB::raw('SUM(gio.amount) as sold'),
                DB::raw('SUM(gio.amount * gio.price) as revenue')
            )
            ->orderByDesc('sold')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact('orderCards', 'revenue', 'topGoods'));
    }

    /**
     * Выручка по оплаченным заказам (без ожидающих оплаты и отменённых)
     * за период, отсчитанный по дате создания заказа.
     */
    private function revenue($from, $to = null): float {
        $q = DB::table('goodsInOrder as gio')
            ->join('orders as o', 'o.orderID', '=', 'gio.orderID')
            ->whereNotIn('o.status', ['WaitPay', 'Canceled'])
            ->where('o.createdAt', '>=', $from);

        if ($to) {
            $q->where('o.createdAt', '<', $to);
        }

        return (float) $q->sum(DB::raw('gio.amount * gio.price'));
    }
}
