<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\attributes;
use App\Models\category;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index() {
        $categories = category::orderBy('name')->paginate(30);
        return view('admin.categories.index', compact('categories'));
    }

    public function create() {
        return view('admin.categories.create', [
            'allAttributes' => $this->attributesForJs(),
        ]);
    }

    public function store(StoreCategoryRequest $request) {
        $category = category::create(['name' => $request->validated()['name']]);
        $this->syncAttributes($category, (array) $request->input('attributes', []));
        return redirect()->route('admin.categories.index')->with('ok', 'Категория создана');
    }

    public function edit(category $category) {
        $category->load('attributesSets.attributes');
        return view('admin.categories.edit', [
            'category'      => $category,
            'allAttributes' => $this->attributesForJs(),
            'rows'          => $this->existingRows($category),
        ]);
    }

    public function update(StoreCategoryRequest $request, category $category) {
        $category->update(['name' => $request->validated()['name']]);
        $this->syncAttributes($category, (array) $request->input('attributes', []));
        return redirect()->route('admin.categories.index')->with('ok', 'Сохранено');
    }

    public function destroy(category $category) {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('ok', 'Удалено');
    }

    private function attributesForJs() {
        return attributes::orderBy('name')->get()->map(function ($a) {
            return [
                'id'         => $a->attributeID,
                'identifier' => $a->identifier,
                'name'       => $a->name,
                'baseType'   => $a->baseType(),
                'list'       => implode(', ', $a->options()),
            ];
        })->values();
    }

    private function existingRows(category $category) {
        return $category->attributesSets->map(function ($set) {
            $a = $set->attributes;
            if (!$a) {
                return null;
            }
            return [
                'identifier' => $a->identifier,
                'existingID' => $a->attributeID,
                'name'       => $a->name,
                'type'       => $a->baseType(),
                'list'       => implode(', ', $a->options()),
            ];
        })->filter()->values();
    }

    private function syncAttributes(category $category, array $rows): void {
        $attributeIDs = [];

        foreach ($rows as $row) {
            $identifier = trim((string) ($row['identifier'] ?? ''));
            $name       = trim((string) ($row['name'] ?? ''));
            $existing   = trim((string) ($row['existingID'] ?? ''));
            $type       = $row['type'] ?? null;
            $list       = $row['list'] ?? null;

            if ($identifier === '' && $name === '' && $existing === '') {
                continue;
            }

            if ($existing !== '' && ctype_digit($existing)) {
                $attr = attributes::find((int) $existing);
                if ($attr) {
                    $attributeIDs[] = (int) $attr->attributeID;
                    continue;
                }
            }

            if ($identifier === '') { $identifier = $name; }
            if ($name === '') { $name = $identifier; }

            $attr = attributes::whereRaw('LOWER(identifier) = ?', [mb_strtolower($identifier)])->first();
            if (!$attr) {
                if (!in_array($type, ['string', 'number', 'float', 'boolean', 'list'], true)) {
                    continue;
                }
                $attr = attributes::create([
                    'identifier' => $identifier,
                    'name'       => $name,
                    'type'       => attributes::encodeType($type, $list),
                ]);
            }
            $attributeIDs[] = (int) $attr->attributeID;
        }

        $attributeIDs = array_values(array_unique($attributeIDs));

        DB::table('attributesSets')->where('categoryID', $category->categoryID)->delete();
        foreach ($attributeIDs as $aid) {
            DB::table('attributesSets')->insert([
                'attributeID' => $aid,
                'categoryID'  => $category->categoryID,
            ]);
        }
    }
}
