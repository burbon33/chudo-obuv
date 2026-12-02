@extends('layouts.app')
@section('title','Оформление заказа')
@section('content')
<h2>Оформление заказа</h2>
<p>Заказ будет оформлен на <b>{{ auth()->user()->full_name }}</b>.</p>
<form method="post" action="{{ route('orders.store') }}">
    @csrf <button class="btn">Подтвердить заказ</button>
    <a href="{{ route('cart.index') }}" class="btn secondary">Вернуться в корзину</a>
</form>
@endsection