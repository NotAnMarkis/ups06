<?php

namespace App\Http\Controllers;

use App\Models\order;

class OrderController extends Controller
{
    public function index() {
        $orders = order::with('items.goods', 'payment')->where('userID', auth()->id())->orderByDesc('createdAt')->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function show(order $order) {
        abort_unless($order->userID === auth()->id(), 403);
        $order->load('items.good', 'payment');
        return view('orders.show', compact('order'));
    }
}
