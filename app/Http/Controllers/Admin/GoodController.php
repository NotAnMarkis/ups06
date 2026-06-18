<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category;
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

}
