<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\category;

class CategoryController extends Controller
{
    public function index() {
        $categories = category::orderBy('name')->paginate(30);
        return view('admin.categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request) {
        category::create($request->validated());
        return redirect('admin.categories.index');
    }

    public function edit(StoreCategoryRequest $request, category $category) {
        $category->update($request->validated());
        return redirect('admin.categories.index');
    }

    public function destroy(category $category) {
        $category->delete();
        return redirect('admin.categories.index');
    }
}
