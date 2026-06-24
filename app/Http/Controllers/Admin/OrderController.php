<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\good;
use App\Models\order;
use App\Services\YooKassaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request) {
        $query = order::with('user', 'items', 'payment')->orderByDesc('createdAt');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(30)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(order $order) {
        $order->load('items.goods.category', 'items.goods.manufacture', 'payment', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, order $order) {
        $data = $request->validate([
            'status' => ['required', 'in:Canceled,WaitPay,Prepair,ReadyForTake,ReadyForDelivery,InDelivery,Completed'],
        ]);

        $newStatus = $data['status'];
        $wasCanceled = $order->status === 'Canceled';

        DB::transaction(function () use ($order, $newStatus, $wasCanceled) {
            // При отмене заказа возвращаем количество товаров на склад.
            // Только если заказ не был отменён ранее — чтобы не вернуть дважды.
            if ($newStatus === 'Canceled' && !$wasCanceled) {
                $order->load('items');
                foreach ($order->items as $item) {
                    good::where('goodID', $item->goodID)->increment('quantity', $item->amount);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('ok', $newStatus === 'Canceled' && !$wasCanceled
            ? 'Заказ отменён, товары возвращены на склад.'
            : 'Статус обновлён');
    }

    public function checkPayment(order $order) {
        try {
            $status = app(YooKassaService::class)->refreshOrderPaymentStatus($order);
        } catch (\Throwable $e) {
            return back()->with('error', 'Не удалось проверить платёж: '.$e->getMessage());
        }
        if ($status === 'succeeded') {
            return back()->with('ok', 'Оплата подтверждена, заказ переведён в «Подготовка».');
        }
        return back()->with('error', 'Оплата пока не поступила (статус: '.($status ?? 'неизвестен').').');
    }
}
