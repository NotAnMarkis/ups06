<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\good;
use App\Models\manufacture;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request) {
        $query = good::query()->where('onSale', true);

        if ($request->filled('category')) {
            $query->where('categoryID', $request->category);
        }

        if ($request->filled('manufacture')) {
            $query->where('manufactureID', $request->manufacture);
        }

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        if ($request->filled('price_from')) {
            $query->where('price', '>=', (float) $request->price_from);
        }

        if ($request->filled('price_to')) {
            $query->where('price', '<=', (float) $request->price_to);
        }

        if ($request->boolean('in_stock')) {
            $query->where('quantity', '>', 0);
        }

        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
            case 'new':
            default:
                $query->orderBy('createdAt', 'desc');
                break;
        }

        $goods = $query->with(['category', 'manufacture'])->paginate(16)->withQueryString();

        $categories = category::orderBy('name')->get();
        $manufactures = manufacture::orderBy('name')->get();

        return view('catalog.index', compact('goods', 'categories', 'manufactures'));
    }

    public function show($id) {
        $good = good::with(['category', 'manufacture', 'goodAttributes.attribute'])
            ->where('onSale', true)
            ->findOrFail($id);
        return view('catalog.show', compact('good'));
    }
}
