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

        $row = cart::firstOrNew([
            'userID' => auth()->id(),
            'goodID' => $good->goodID,
        ]);
        $row->amount = min(($row->amount ?? 0) + $request->amount, $good->quantity);
        $row->save();

        return redirect()->route('cart.index')->with('ok', 'Добавлено в корзину');
    }

    public function update(Request $request, int $goodID) {
        $data = $request->validate(['amount' => ['required', 'integer', 'min:1']]);
        $row = cart::where('userID', auth()->id())->where('goodID', $goodID)->firstOrFail();
        $good = good::findOrFail($goodID);
        $row->amount = min($data['amount'], $good->quantity);
        $row->save();
        return back();
    }

    public function destroy(int $goodID) {
        cart::where('userID', auth()->id())->where('goodID', $goodID)->delete();
        return back();
    }
}
