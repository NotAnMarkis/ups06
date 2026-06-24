<?php
    $initialRows = old('attributes');
    if ($initialRows === null) {
        $initialRows = isset($rows) ? (is_array($rows) ? $rows : $rows->toArray()) : [];
    }
    $catFormData = [
        'all'  => $allAttributes ?? [],
        'rows' => array_values($initialRows),
    ];
?>
<div class="space-y-6" x-data="categoryForm(<?php echo htmlspecialchars(json_encode($catFormData), ENT_QUOTES); ?>)">
    <div>
        <label class="field-label">Название</label>
        <input type="text" name="name" value="<?php echo e(old('name', $category->name ?? '')); ?>" class="field-input" required>
        @error('name') <div class="text-sm text-red-600 mt-1"><?php echo e($message); ?></div> @enderror
    </div>

    <div>
        <div class="flex items-center justify-between mb-2">
            <span class="field-label mb-0">Атрибуты категории</span>
            <button type="button" class="btn-ghost px-3 py-1 text-sm" x-on:click="addRow()">+ Добавить атрибут</button>
        </div>

        <datalist id="attr-suggestions">
            <template x-for="a in all" :key="a.id">
                <option :value="a.identifier"></option>
            </template>
        </datalist>

        <div class="card overflow-hidden" x-show="rows.length">
            <table class="w-full text-sm">
                <thead class="bg-ink-50 text-left">
                    <tr>
                        <th class="px-3 py-2">Идентификатор</th>
                        <th class="px-3 py-2">Название</th>
                        <th class="px-3 py-2">Тип атрибута</th>
                        <th class="px-3 py-2 w-12"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    <template x-for="(row, i) in rows" :key="i">
                        <tr>
                            <td class="px-3 py-2 align-top">
                                <input type="text" list="attr-suggestions" class="field-input"
                                       :name="'attributes['+i+'][identifier]'"
                                       x-model="row.identifier"
                                       x-on:input="onIdentifier(row)"
                                       placeholder="напр. ram, color">
                                <input type="hidden" :name="'attributes['+i+'][existingID]'" :value="row.existingID">
                                <p class="text-xs text-ink-500 mt-1" x-show="row.locked">
                                    Существующий атрибут №<span x-text="row.existingID"></span>
                                </p>
                            </td>
                            <td class="px-3 py-2 align-top">
                                <input type="text" class="field-input"
                                       :name="'attributes['+i+'][name]'"
                                       x-model="row.name"
                                       :readonly="row.locked"
                                       :class="row.locked ? 'opacity-60' : ''"
                                       placeholder="напр. Оперативная память">
                            </td>
                            <td class="px-3 py-2 align-top">
                                <select class="field-input"
                                        :name="'attributes['+i+'][type]'"
                                        x-model="row.type"
                                        :disabled="row.locked"
                                        :class="row.locked ? 'opacity-60' : ''">
                                    <option value="">— выберите тип —</option>
                                    <option value="string">Строка</option>
                                    <option value="number">Число</option>
                                    <option value="float">Дробное число</option>
                                    <option value="boolean">Булевое значение</option>
                                    <option value="list">Список (значение из списка)</option>
                                </select>
                                <input type="hidden" :name="'attributes['+i+'][type]'" :value="row.type" x-show="row.locked">
                                <div class="mt-2" x-show="row.type === 'list'">
                                    <input type="text" class="field-input"
                                           :name="'attributes['+i+'][list]'"
                                           x-model="row.list"
                                           :readonly="row.locked"
                                           placeholder="Значения через запятую: 8, 16, 32">
                                </div>
                            </td>
                            <td class="px-3 py-2 align-top text-right">
                                <button type="button" class="btn-danger px-2 py-1 text-sm" x-on:click="removeRow(i)">−</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <p class="text-sm text-ink-500" x-show="!rows.length">
            Пока нет атрибутов. Нажмите «+ Добавить атрибут», чтобы задать характеристики этой категории.
        </p>
    </div>
</div>

<script>
function categoryForm(data) {
    return {
        all: data.all || [],
        rows: (data.rows || []).map(function (r) {
            return {
                identifier: r.identifier || '',
                existingID: r.existingID || '',
                name: r.name || '',
                type: r.type || '',
                list: r.list || '',
                locked: !!r.existingID,
            };
        }),
        addRow: function () {
            this.rows.push({ identifier: '', existingID: '', name: '', type: '', list: '', locked: false });
        },
        removeRow: function (i) {
            this.rows.splice(i, 1);
        },
        onIdentifier: function (row) {
            var key = (row.identifier || '').trim().toLowerCase();
            var match = this.all.find(function (a) { return (a.identifier || '').toLowerCase() === key; });
            if (match) {
                row.existingID = match.id;
                row.name = match.name;
                row.type = match.baseType;
                row.list = match.list || '';
                row.locked = true;
            } else {
                row.existingID = '';
                row.locked = false;
                if (!row.name) { row.name = row.identifier; }
            }
        },
    };
}
</script>
