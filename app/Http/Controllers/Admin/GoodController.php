<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGoodRequest;
use App\Http\Requests\Admin\UpdateGoodRequest;
use App\Models\category;
use App\Models\good;
use App\Models\manufacture;

class GoodController extends Controller
{
    public function index() {
        $goods = good::with('category','manufacture')->orderByDesc('createdAt')->paginate(20);
        return view('admin.goods.index', compact('goods'));
    }

    public function create() {
        return view('admin.goods.create', [
            'categories' => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
        ]);
    }

    public function store(StoreGoodRequest $request) {
        $data = $request->validated();
        $data['mainImage'] = $request->file('mainImage')->store('goods', 'public');
        $data['secondImage'] = $request->file('secondImage')->store('goods', 'public');
        $data['thirdImage'] = $request->file('thirdImage')->store('goods', 'public');
        good::create($data);
        return redirect()->route('admin.goods.index')->with('ok', 'Товар создан');
    }

    public function edit(good $good) {
        return view('admin.goods.edit', [
            'good' => $good,
            'categories' => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateGoodRequest $request, good $good) {
        $data = $request->validated();
        if ($request->hasFile('mainImage')) $data['mainImage'] = $request->file('mainImage')->store('goods', 'public');
        if ($request->hasFile('secondImage')) $data['secondImage'] = $request->file('secondImage')->store('goods', 'public');
        if ($request->hasFile('thirdImage')) $data['thirdImage'] = $request->file('thirdImage')->store('goods', 'public');
        $good->update($data);
        return redirect()->route('admin.goods.index')->with('ok', 'Сохранено');
    }

    public function destroy(good $good) {
        $good->delete();
        return back()->with('ok','Удалено');
    }
}
