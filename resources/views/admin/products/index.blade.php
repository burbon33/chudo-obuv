@extends('layouts.app')
@section('title','Товары — админка')
@section('content')
<h2>Товары</h2>
<a href="{{ route('admin.products.create') }}" class="btn">+ Добавить товар</a>
<table style="margin-top:16px"><tr><th>ID</th><th>Фото</th><th>Название</th><th>Производитель</th><th>Цена</th><th>Остаток</th><th></th></tr>
    @foreach($products as $p)
        <tr @if($p->total_quantity<=3) style="background:var(--warn);color:#fff" @endif>
            <td>{{ $p->id }}</td>
            <td><img src="{{ $p->image_url }}" style="height:40px;"></td>
            <td>{{ $p->name }}</td><td>{{ $p->manufacturer->name }}</td><td>{{ number_format($p->price,2,',',' ') }} ₽</td><td>{{ $p->total_quantity }}</td>
            <td>
                <a href="{{ route('admin.products.edit',$p) }}">ред.</a>
                <form method="post" action="{{ route('admin.products.destroy',$p) }}" style="display:inline" onsubmit="return confirm('Удалить товар?')">@csrf @method('delete')<button class="btn-link" style="color:#b22">удалить</button></form>
            </td>
        </tr>
    @endforeach
</table>
<div style="margin-top:16px">{{ $products->links() }}</div>
@endsection