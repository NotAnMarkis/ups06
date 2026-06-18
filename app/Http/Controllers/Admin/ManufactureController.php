<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreManufactureRequest;
use App\Models\manufacture;

class ManufactureController
{
    public function index() {
        $manufactures = manufacture::all();
        return view('admin.manufacture.index', compact('manufactures'));
    }

    public function store(StoreManufactureRequest $request) {
        manufacture::create($request->validated());
        return redirect()->route('admin.manufacture.index')->with('ok', 'Производитель добавлен');
    }

    public function edit(StoreManufactureRequest $request, manufacture $manufacture) {
        $manufacture->update($request->validated());
        return redirect()->route('admin.manufacture.index')->with('ok', 'Сохранено');
    }

    public function destroy(manufacture $manufacture) {
        $manufacture->delete();
        return redirect()->route('admin.manufacture.index')->with('ok', 'Удалено');
    }
}
