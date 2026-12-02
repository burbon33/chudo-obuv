@extends('layouts.app')
@section('title','Редактирование заказа №'.$order->id)
@section('content')
<h2>Редактирование заказа №{{ $order->id }}</h2>
<form method="post" action="{{ route('admin.orders.update',$order) }}">
    @csrf @method('put')
    <div class="row"><label>Фамилия</label><input name="customer_last_name" value="{{ old('customer_last_name',$order->customer_last_name) }}" required></div>
    <div class="row"><label>Имя</label><input name="customer_first_name" value="{{ old('customer_first_name',$order->customer_first_name) }}" required></div>
    <div class="row"><label>Отчество</label><input name="customer_middle_name" value="{{ old('customer_middle_name',$order->customer_middle_name) }}"></div>
    <div class="row"><label>Статус</label><select name="status">@foreach(['new','processing','completed','cancelled'] as $st)<option value="{{ $st }}" @selected($order->status===$st)>{{ $st }}</option>@endforeach</select></div>
    <h3>Состав</h3>
    <table><tr><th>Модель</th><th>Размер</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
        @foreach($order->items as $i)<tr><td>{{ $i->productSize->product->name }}</td><td>{{ $i->productSize->size->value }}</td><td>{{ $i->quantity }}</td><td>{{ number_format($i->price,2,',',' ') }} ₽</td><td>{{ number_format($i->price*$i->quantity,2,',',' ') }} ₽</td></tr>@endforeach
    </table>
    <div style="margin-top:16px"><button class="btn">Сохранить</button></div>
</form>
@endsection