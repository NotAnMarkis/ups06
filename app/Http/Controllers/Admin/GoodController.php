<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGoodRequest;
use App\Http\Requests\Admin\UpdateGoodRequest;
use App\Models\category;
use App\Models\good;
use App\Models\manufacture;
use Illuminate\Http\Request;

class GoodController extends Controller
{
    public function index(Request $request) {
        $query = good::with('category', 'manufacture');

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($qb) use ($term) {
                $qb->where('name', 'like', $term)
                   ->orWhere('description', 'like', $term);
            });
        }

        $goods = $query->orderByDesc('createdAt')->paginate(20)->withQueryString();
        return view('admin.goods.index', compact('goods'));
    }

    public function create() {
        return view('admin.goods.create', [
            'categories'   => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
        ]);
    }

    public function store(StoreGoodRequest $request) {
        $data = $request->validated();
        unset($data['mainImage'], $data['secImage'], $data['thirdImage']);

        $data['mainImage'] = $request->file('mainImage')->store('goods', 'public');
        if ($request->hasFile('secImage')) {
            $data['secImage'] = $request->file('secImage')->store('goods', 'public');
        }
        if ($request->hasFile('thirdImage')) {
            $data['thirdImage'] = $request->file('thirdImage')->store('goods', 'public');
        }
        $data['onSale'] = (bool) ($data['onSale'] ?? false);

        good::create($data);
        return redirect()->route('admin.goods.index')->with('ok', 'Товар создан');
    }

    public function edit(good $good) {
        return view('admin.goods.edit', [
            'good'         => $good,
            'categories'   => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateGoodRequest $request, good $good) {
        $data = $request->validated();
        unset($data['mainImage'], $data['secImage'], $data['thirdImage']);

        if ($request->hasFile('mainImage')) {
            $data['mainImage'] = $request->file('mainImage')->store('goods', 'public');
        }
        if ($request->hasFile('secImage')) {
            $data['secImage'] = $request->file('secImage')->store('goods', 'public');
        }
        if ($request->hasFile('thirdImage')) {
            $data['thirdImage'] = $request->file('thirdImage')->store('goods', 'public');
        }
        $data['onSale'] = (bool) ($data['onSale'] ?? false);

        $good->update($data);
        return redirect()->route('admin.goods.index')->with('ok', 'Сохранено');
    }

    public function destroy(good $good) {
        $good->delete();
        return back()->with('ok', 'Удалено');
    }
}
