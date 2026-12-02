@extends('layouts.app')
@section('title','Заказы')
@section('content')
<h2>Заказы</h2>
<table><tr><th>№</th><th>Дата</th><th>Клиент</th><th>Статус</th><th>Сумма</th><th></th></tr>
    @foreach($orders as $o)<tr><td>{{ $o->id }}</td><td>{{ $o->created_at->format('d.m.Y H:i') }}</td><td>{{ $o->customer_full_name }}</td><td>{{ $o->status }}</td><td>{{ number_format($o->total, 2, ',', ' ') }} ₽</td><td><a href="{{ route('orders.show',$o) }}">состав</a></td></tr>@endforeach
</table>
<div style="margin-top:16px">{{ $orders->links() }}</div>
@endsection