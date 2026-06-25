<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGoodRequest;
use App\Http\Requests\Admin\UpdateGoodRequest;
use App\Models\category;
use App\Models\good;
use App\Models\manufacture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodController extends Controller
{
    public function index(Request $request) {
        $query = good::with('category', 'manufacture')->withCount('ordersitem');

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($qb) use ($term) {
                $qb->where('name', 'like', $term)
                   ->orWhere('description', 'like', $term);
            });
        }

        if ($request->filled('category')) {
            $query->where('categoryID', $request->category);
        }

        if ($request->filled('manufacture')) {
            $query->where('manufactureID', $request->manufacture);
        }

        $goods = $query->orderByDesc('createdAt')->paginate(20)->withQueryString();

        return view('admin.goods.index', [
            'goods'        => $goods,
            'categories'   => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
        ]);
    }

    public function create() {
        if (category::count() === 0) {
            return redirect()->route('admin.categories.create')
                ->with('error', 'Нельзя создать товар: сначала добавьте хотя бы одну категорию.');
        }
        if (manufacture::count() === 0) {
            return redirect()->route('admin.manufactures.create')
                ->with('error', 'Нельзя создать товар: сначала добавьте хотя бы одного производителя.');
        }
        return view('admin.goods.create', [
            'categories'   => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
            'attrMap'      => $this->attributeMap(),
            'values'       => [],
        ]);
    }

    public function store(StoreGoodRequest $request) {
        if (category::count() === 0 || manufacture::count() === 0) {
            return redirect()->route('admin.goods.index')
                ->with('error', 'Нельзя создать товар: нужны хотя бы одна категория и один производитель.');
        }

        $data = $request->validated();

        $attrValues = $this->validateAttributes($data['categoryID'], (array) $request->input('attrs', []));

        unset($data['mainImage'], $data['secImage'], $data['thirdImage']);
        $data['mainImage'] = $request->file('mainImage')->store('goods', 'public');
        if ($request->hasFile('secImage')) {
            $data['secImage'] = $request->file('secImage')->store('goods', 'public');
        }
        if ($request->hasFile('thirdImage')) {
            $data['thirdImage'] = $request->file('thirdImage')->store('goods', 'public');
        }
        $data['onSale'] = (bool) ($data['onSale'] ?? false);

        $good = good::create($data);
        $this->syncGoodAttributes($good, $attrValues);

        return redirect()->route('admin.goods.index')->with('ok', 'Товар создан');
    }

    public function edit(good $good) {
        $good->load('goodAttributes');
        return view('admin.goods.edit', [
            'good'         => $good,
            'categories'   => category::orderBy('name')->get(),
            'manufactures' => manufacture::orderBy('name')->get(),
            'attrMap'      => $this->attributeMap(),
            'values'       => $good->goodAttributes->pluck('value', 'attributeID')->toArray(),
        ]);
    }

    public function update(UpdateGoodRequest $request, good $good) {
        $data = $request->validated();

        $attrValues = $this->validateAttributes($data['categoryID'], (array) $request->input('attrs', []));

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
        $this->syncGoodAttributes($good, $attrValues);

        return redirect()->route('admin.goods.index')->with('ok', 'Сохранено');
    }

    public function destroy(good $good) {
        if ($good->ordersitem()->exists()) {
            $good->update(['onSale' => false]);
            return back()->with('ok', 'Товар уже был в заказах, поэтому удалить его нельзя. С товара снята пометка «На продаже».');
        }

        $good->delete();
        return back()->with('ok', 'Товар удалён');
    }

    private function attributeMap(): array {
        $map = [];
        foreach (category::with('attributesSets.attributes')->get() as $cat) {
            $items = [];
            foreach ($cat->attributesSets as $set) {
                $a = $set->attributes;
                if (!$a) {
                    continue;
                }
                $items[] = [
                    'id'       => $a->attributeID,
                    'name'     => $a->name,
                    'baseType' => $a->baseType(),
                    'options'  => $a->options(),
                ];
            }
            $map[$cat->categoryID] = $items;
        }
        return $map;
    }

    private function validateAttributes($categoryID, array $input): array {
        $category = category::with('attributesSets.attributes')->find($categoryID);
        $result = [];
        $errors = [];

        if ($category) {
            foreach ($category->attributesSets as $set) {
                $a = $set->attributes;
                if (!$a) {
                    continue;
                }
                $key = $a->attributeID;
                $raw = isset($input[$key]) ? trim((string) $input[$key]) : '';
                $base = $a->baseType();

                if ($raw === '') {
                    $errors["attrs.$key"] = 'Заполните атрибут «' . $a->name . '».';
                    continue;
                }

                if ($base === 'number') {
                    if (!preg_match('/^-?[0-9]+$/', $raw)) {
                        $errors["attrs.$key"] = 'Атрибут «' . $a->name . '» должен быть целым числом.';
                        continue;
                    }
                } elseif ($base === 'float') {
                    $normalized = str_replace(',', '.', $raw);
                    if (!is_numeric($normalized)) {
                        $errors["attrs.$key"] = 'Атрибут «' . $a->name . '» должен быть числом.';
                        continue;
                    }
                    $raw = $normalized;
                } elseif ($base === 'boolean') {
                    if (!in_array($raw, ['Да', 'Нет'], true)) {
                        $errors["attrs.$key"] = 'Атрибут «' . $a->name . '» — выберите Да или Нет.';
                        continue;
                    }
                } elseif ($base === 'list') {
                    if (!in_array($raw, $a->options(), true)) {
                        $errors["attrs.$key"] = 'Атрибут «' . $a->name . '» — выберите значение из списка.';
                        continue;
                    }
                } elseif ($base === 'string') {
                    if (mb_strlen($raw) > 100) {
                        $errors["attrs.$key"] = 'Атрибут «' . $a->name . '» — не более 100 символов.';
                        continue;
                    }
                }

                $result[$key] = $raw;
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        return $result;
    }

    private function syncGoodAttributes(good $good, array $values): void {
        DB::table('goodsAttributes')->where('goodID', $good->goodID)->delete();
        foreach ($values as $attributeID => $value) {
            DB::table('goodsAttributes')->insert([
                'goodID'      => $good->goodID,
                'attributeID' => $attributeID,
                'value'       => $value,
            ]);
        }
    }
}
