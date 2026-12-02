@extends('layouts.app')
@section('title','Каталог')
@section('content')
<h2>Каталог обуви</h2>

@auth
<form method="get" class="filters">
    <div>
        <label>Поиск</label>
        <input name="q" value="{{ request('q') }}">
    </div>
    <div>
        <label>Категория</label>
        <select name="category_id">
            <option value="">Все</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Производитель</label>
        <select name="manufacturer_id">
            <option value="">Все</option>
            @foreach($manufacturers as $m)
                <option value="{{ $m->id }}" @selected(request('manufacturer_id')==$m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Размер</label>
        <select name="size_id">
            <option value="">Любой</option>
            @foreach($sizes as $s)
                <option value="{{ $s->id }}" @selected(request('size_id')==$s->id)>{{ $s->value }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Сортировка</label>
        <select name="sort">
            <option value="name" @selected(request('sort','name')==='name')>По названию</option>
            <option value="price" @selected(request('sort')==='price')>По цене</option>
            <option value="total_quantity" @selected(request('sort')==='total_quantity')>По наличию</option>
        </select>
    </div>
    <div>
        <label>Направление</label>
        <select name="dir">
            <option value="asc" @selected(request('dir','asc')==='asc')>Возр.</option>
            <option value="desc" @selected(request('dir')==='desc')>Убыв.</option>
        </select>
    </div>
    
    <!-- Блок с галочкой (выровнен) -->
    <div style="display: flex; align-items: flex-end; padding-bottom: 8px;">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; height: 38px;">
            <input type="checkbox" name="only_available" value="1" @checked(request('only_available')) style="width: 18px; height: 18px; margin: 0; cursor: pointer;">
            <span style="font-size: 14px;">В наличии</span>
        </label>
    </div>

    <!-- Кнопка "Применить" (выровнена) -->
    <div style="display: flex; align-items: flex-end; padding-bottom: 8px;">
        <button class="btn" style="width: 100%; height: 38px;">Применить</button>
    </div>
</form>
@endauth

<div class="grid">
    @foreach($products as $p)
        <div class="card {{ $p->total_quantity <= 3 ? 'warn' : '' }}">
            <a href="{{ route('products.show',$p) }}" class="img">
                <img src="{{ $p->image_url }}" alt="{{ $p->name }}">
            </a>
            <div class="body">
                <h3><a href="{{ route('products.show',$p) }}" style="color:inherit">{{ $p->name }}</a></h3>
                <div class="meta">{{ $p->manufacturer->name }}</div>
                <div class="price">{{ number_format($p->price, 2, ',', ' ') }} ₽</div>
                <div class="sizes">
                    Размеры: 
                    @foreach($p->sizes->sortBy(fn($s)=>$s->size->sort) as $ps)
                        <span class="badge {{ $ps->quantity > 0 ? '' : 'warn' }}">{{ $ps->size->value }}@if($ps->quantity>0) ({{ $ps->quantity }})@endif</span> 
                    @endforeach
                </div>
                @if($p->total_quantity == 0)
                    <div class="meta" style="color:#fff; font-weight: bold; margin-top:6px">Нет в наличии</div>
                @elseif($p->total_quantity <= 3)
                    <div class="meta" style="color:#fff; margin-top:6px">Мало на складе — {{ $p->total_quantity }} шт.</div>
                @endif
            </div>
        </div>
    @endforeach
</div>
<div style="margin-top:20px">{{ $products->links() }}</div>
@endsection