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
        $total = $items->sum(fn($i) => $i->amount * $i->good->price);
        return view('checkout.index', compact('items', 'total'));
    }

    public function store(CheckoutRequest $request, YooKassaService $yk) {
        $userID = auth()->id();
        $items = cart::with('good')->where('userID', $userID)->get();
        abort_if($items->isEmpty(), 400, 'Корзина пуста');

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
}
