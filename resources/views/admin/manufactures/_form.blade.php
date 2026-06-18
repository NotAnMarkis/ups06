@php $manufacture = $manufacture ?? null; @endphp
<div>
    <label class="block text-sm font-medium">Название</label>
    <input name="name" value="{{old('name', $manufacture->name ?? '')}}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
    @error('name')<p class="text-red-600 text-sm">{{$message}}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium">Описание</label>
    <textarea name="description" rows="3" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">{{old('description', $manufacture->description ?? '')}}</textarea>
</div>
