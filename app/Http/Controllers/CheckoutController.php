<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\cart;
use App\Models\order;
use App\Models\ordersItem;
use App\Models\payment;
use App\Services\YooKassaService;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index() {
        $items = cart::with('good')->where('userID', auth()->id())->get();
        abort_if($items->isEmpty(), 400, 'Корзина пуста');

        if ($redirect = $this->ensureStock(auth()->id(), $items)) {
            return $redirect;
        }

        $total = $items->sum(fn($i) => $i->amount * $i->good->price);
        return view('checkout.index', compact('items', 'total'));
    }

    public function store(CheckoutRequest $request, YooKassaService $yk) {
        $userID = auth()->id();
        $items = cart::with('good')->where('userID', $userID)->get();
        abort_if($items->isEmpty(), 400, 'Корзина пуста');

        if ($redirect = $this->ensureStock($userID, $items)) {
            return $redirect;
        }

        $info = DB::transaction(function () use ($items, $userID, $request, $yk) {
            $order = order::create([
                'userID' => $userID,
                'status' => 'WaitPay',
                'takeVariant' => $request->takeVariant,
            ]);

            foreach ($items as $ci) {
                if ($ci->good->quantity < $ci->amount) {
                    abort(409, "Недостаточно товара: {$ci->good->name}");
                }
                ordersItem::create([
                    'orderID' => $order->orderID,
                    'goodID'  => $ci->goodID,
                    'amount'  => $ci->amount,
                    'price'   => $ci->good->price,
                ]);
                $ci->good->decrement('quantity', $ci->amount);
            }

            $order = $order->fresh()->load('items.goods', 'user');

            $info = $yk->createPayment($order);

            payment::create([
                'orderID' => $order->orderID,
                'yookassaPaymentID' => $info['id'],
                'status' => $info['status'],
                'amount' => $order->total,
            ]);

            cart::where('userID', $userID)->delete();

            return $info;
        });

        return redirect()->away($info['url']);
    }

    /**
     * Сверяет количество товаров в корзине с актуальным остатком на складе.
     * Если остатка стало меньше — корректирует корзину и возвращает redirect
     * с уведомлением и списком изменённых товаров для подсветки.
     */
    private function ensureStock(int $userID, $items) {
        $reduced = [];

        foreach ($items as $ci) {
            $available = (int) $ci->good->quantity;
            if ($available < $ci->amount) {
                $reduced[] = $ci->goodID;
                if ($available > 0) {
                    cart::where('userID', $userID)->where('goodID', $ci->goodID)->update(['amount' => $available]);
                } else {
                    cart::where('userID', $userID)->where('goodID', $ci->goodID)->delete();
                }
            }
        }

        if (!empty($reduced)) {
            return redirect()->route('cart.index')
                ->with('error', 'Количество некоторых товаров в наличии было изменено — их стало меньше, чем вы хотите приобрести. Количество товаров в корзине было обновлено.')
                ->with('reducedGoods', $reduced);
        }

        return null;
    }
}
