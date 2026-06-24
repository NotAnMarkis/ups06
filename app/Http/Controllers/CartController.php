<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Models\cart;
use App\Models\good;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        $items = cart::with('good.manufacture','good.category')->where('userID', auth()->id())->get();
        $total = $items->sum(fn($i) => $i->amount * $i->good->price);
        return view('cart.index', compact('items', 'total'));
    }

    public function store(AddToCartRequest $request) {
        $good = good::findOrFail($request->goodID);
        abort_unless($good->onSale && $good->quantity > 0, 404);

        $userID = auth()->id();
        $existing = cart::where('userID', $userID)->where('goodID', $good->goodID)->first();
        $amount = min((($existing->amount ?? 0) + $request->amount), $good->quantity);

        if ($existing) {
            cart::where('userID', $userID)->where('goodID', $good->goodID)->update(['amount' => $amount]);
        } else {
            cart::insert(['userID' => $userID, 'goodID' => $good->goodID, 'amount' => $amount]);
        }

        return redirect()->route('cart.index')->with('ok', 'Добавлено в корзину');
    }

    public function update(Request $request, int $goodID) {
        $data = $request->validate(['amount' => ['required', 'integer', 'min:1']]);
        $good = good::findOrFail($goodID);

        $exists = cart::where('userID', auth()->id())->where('goodID', $goodID)->exists();
        abort_unless($exists, 404);

        cart::where('userID', auth()->id())->where('goodID', $goodID)
            ->update(['amount' => min($data['amount'], $good->quantity)]);

        return back();
    }

    public function destroy(int $goodID) {
        cart::where('userID', auth()->id())->where('goodID', $goodID)->delete();
        return back();
    }
}
