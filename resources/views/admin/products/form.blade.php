@extends('layouts.app')
@section('title', $product->exists ? 'Редактирование товара' : 'Новый товар')
@section('content')
<h2>{{ $product->exists ? 'Редактирование товара' : 'Новый товар' }}</h2>
<form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}">
    @csrf @if($product->exists) @method('put') @endif
    <div class="row"><label>Название</label><input name="name" value="{{ old('name',$product->name) }}" required></div>
    <div class="row"><label>Категория</label><select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="row"><label>Подкатегория</label><select name="subcategory_id"><option value="">—</option>@foreach($subcategories as $s)<option value="{{ $s->id }}" @selected(old('subcategory_id',$product->subcategory_id)==$s->id)>{{ $s->name }}</option>@endforeach</select></div>
    <div class="row"><label>Производитель</label><select name="manufacturer_id" required>@foreach($manufacturers as $m)<option value="{{ $m->id }}" @selected(old('manufacturer_id',$product->manufacturer_id)==$m->id)>{{ $m->name }}</option>@endforeach</select></div>
    <div class="row"><label>Состав</label><textarea name="composition" rows="2">{{ old('composition',$product->composition) }}</textarea></div>
    <div class="row"><label>Описание</label><textarea name="description" rows="3">{{ old('description',$product->description) }}</textarea></div>
    <div class="row"><label>Цена, ₽</label><input name="price" type="number" step="0.01" min="0" value="{{ old('price',$product->price) }}" required></div>
    <div class="row"><label>Изображение</label><input type="file" name="image" accept="image/*">@if($product->exists && $product->image_path)<br><img src="{{ $product->image_url }}" style="height:100px;margin-top:8px">@endif</div>
    <h3>Доступное количество по размерам</h3>
    @php $existing = $product->exists ? $product->sizes->pluck('quantity','size_id')->all() : []; @endphp
    <table><tr><th>Размер</th><th>Количество</th></tr>@foreach($sizes as $s)<tr><td>{{ $s->value }}</td><td><input type="number" min="0" name="sizes[{{ $s->id }}]" value="{{ old('sizes.'.$s->id, $existing[$s->id] ?? 0) }}" style="width:120px"></td></tr>@endforeach</table>
    <div style="margin-top:16px"><button class="btn">Сохранить</button><a href="{{ route('admin.products.index') }}" class="btn secondary">Отмена</a></div>
</form>
@endsection