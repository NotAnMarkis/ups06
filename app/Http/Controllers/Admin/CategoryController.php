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

    public function create() {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request) {
        category::create($request->validated());
        return redirect()->route('admin.categories.index')->with('ok', 'Категория создана');
    }

    public function edit(category $category) {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, category $category) {
        $category->update($request->validated());
        return redirect()->route('admin.categories.index')->with('ok', 'Сохранено');
    }

    public function destroy(category $category) {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('ok', 'Удалено');
    }
}
