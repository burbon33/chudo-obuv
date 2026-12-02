@extends('layouts.app')
@section('title','Заказ №'.$order->id)
@section('content')
<a href="{{ route('orders.index') }}">← К заказам</a>
<h2 style="margin-top:12px">Заказ №{{ $order->id }}</h2>
<p>Дата: {{ $order->created_at->format('d.m.Y H:i') }}<br>Клиент: {{ $order->customer_full_name }}<br>Статус: {{ $order->status }}</p>
<table><tr><th>Модель</th><th>Размер</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
    @foreach($order->items as $i)<tr><td>{{ $i->productSize->product->name }}</td><td>{{ $i->productSize->size->value }}</td><td>{{ $i->quantity }}</td><td>{{ number_format($i->price, 2, ',', ' ') }} ₽</td><td>{{ number_format($i->price * $i->quantity, 2, ',', ' ') }} ₽</td></tr>@endforeach
</table>
<p style="margin-top:12px"><b>Итого: {{ number_format($order->total, 2, ',', ' ') }} ₽</b></p>
@endsection