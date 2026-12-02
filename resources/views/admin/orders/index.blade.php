@extends('layouts.app')
@section('title','Заказы — админка')
@section('content')
<h2>Заказы</h2>
<a href="{{ route('admin.orders.create') }}" class="btn">+ Новый заказ</a>
<form method="get" style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap">
    <input name="q" placeholder="Поиск по ФИО" value="{{ request('q') }}">
    <select name="status"><option value="">Все статусы</option>@foreach(['new','processing','completed','cancelled'] as $st)<option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>@endforeach</select>
    <button class="btn">Фильтр</button>
</form>
<table style="margin-top:16px"><tr><th>№</th><th>Дата</th><th>Клиент</th><th>Позиций</th><th>Статус</th><th>Сумма</th><th></th></tr>
    @foreach($orders as $o)
        <tr>
            <td>{{ $o->id }}</td><td>{{ $o->created_at->format('d.m.Y H:i') }}</td><td>{{ $o->customer_full_name }}</td><td>{{ $o->items_count }}</td><td>{{ $o->status }}</td><td>{{ number_format($o->total,2,',',' ') }} ₽</td>
            <td>
                <a href="{{ route('orders.show',$o) }}">состав</a>
                @if(auth()->user()->isAdmin()) | <a href="{{ route('admin.orders.edit',$o) }}">ред.</a> @endif
                <form method="post" action="{{ route('admin.orders.destroy',$o) }}" style="display:inline" onsubmit="return confirm('Удалить заказ?')">@csrf @method('delete')<button class="btn-link" style="color:#b22">удалить</button></form>
            </td>
        </tr>
    @endforeach
</table>
<div style="margin-top:16px">{{ $orders->links() }}</div>
@endsection