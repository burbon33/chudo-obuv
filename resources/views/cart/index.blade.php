@extends('layouts.app')
@section('title','Корзина')
@section('content')
<h2>Корзина</h2>
@if(empty($items)) 
    <p>Корзина пуста.</p>
@else
<form method="post" action="{{ route('cart.update') }}">
    @csrf
    <table>
        <tr><th>Товар</th><th>Размер</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr>
        @foreach($items as $row)
            <tr>
                <td>{{ $row['ps']->product->name }}</td>
                <td>{{ $row['ps']->size->value }}</td>
                <td>{{ number_format($row['ps']->product->price, 2, ',', ' ') }} ₽</td>
                <td>
                    <input type="number" name="items[{{ $row['ps']->id }}]" value="{{ $row['qty'] }}" min="0" max="{{ $row['ps']->quantity }}" style="width:80px">
                </td>
                <td>{{ number_format($row['sum'], 2, ',', ' ') }} ₽</td>
                <td>
                    <a href="{{ route('cart.remove', $row['ps']->id) }}" style="color:#b22; text-decoration: underline;" onclick="return confirm('Удалить этот товар из корзины?')">удалить</a>
                </td>
            </tr>
        @endforeach
    </table>
    <p style="margin-top:12px"><b>Итого: {{ number_format($total, 2, ',', ' ') }} ₽</b></p>
    <div style="display:flex;gap:12px">
        <button class="btn secondary">Обновить корзину</button>
    </div>
</form>
<form method="get" action="{{ route('orders.create') }}" style="margin-top:12px">
    <button class="btn">Оформить заказ</button>
</form>
@endif
@endsection