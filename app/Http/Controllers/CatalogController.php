<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\good;
use App\Models\goodAttributes;
use App\Models\manufacture;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request) {
        $query = good::where('onSale', true)->where('quantity', '>', 0);

        if ($request->filled('category')) {
            $query->where('categoryID', $request->category);
        }

        if ($request->filled('manufacture')) {
            $query->where('manufactureID', $request->manufacture);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sort = $request->input("sort", 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('createdAt', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
        }

        $goods = $query->with(['category', 'manufacture'])->paginate(16);

        $categories = category::orderBy('name')->get();
        $manufactures = manufacture::orderBy('name')->get();

        return view('catalog.index', compact('goods', 'categories', 'manufactures'));
    }

    public function show($id) {
        $good = good::with(['category', 'manufacture', 'goodAttributes.attribute'])->findOrFail($id);

        if (!$good->onSale || $good->quantity <= 0) {
            abort(404);
        }

        return view('catalog.show', compact('good'));
    }
}
