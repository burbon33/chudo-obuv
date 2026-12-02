@extends('layouts.app')
@section('title','Профиль')
@section('content')
<h2>Мой профиль</h2>
<h3>Данные</h3>
<form method="post" action="{{ route('profile.update') }}" class="form-narrow">
    @csrf @method('put')
    <div class="row"><label>Логин</label><input name="login" value="{{ old('login',$user->login) }}" required></div>
    <div class="row"><label>E-mail</label><input name="email" value="{{ old('email',$user->email) }}"></div>
    <div class="row"><label>Телефон</label><input name="phone" value="{{ old('phone',$user->phone) }}"></div>
    <div class="row"><label>Фамилия</label><input name="last_name" value="{{ old('last_name',$user->last_name) }}" required></div>
    <div class="row"><label>Имя</label><input name="first_name" value="{{ old('first_name',$user->first_name) }}" required></div>
    <div class="row"><label>Отчество</label><input name="middle_name" value="{{ old('middle_name',$user->middle_name) }}"></div>
    <button class="btn">Сохранить</button>
</form>
<h3 style="margin-top:24px">Смена пароля</h3>
<form method="post" action="{{ route('profile.password') }}" class="form-narrow">
    @csrf @method('put')
    <div class="row"><label>Текущий пароль</label><input type="password" name="current_password" required></div>
    <div class="row"><label>Новый пароль</label><input type="password" name="password" required></div>
    <div class="row"><label>Повторите</label><input type="password" name="password_confirmation" required></div>
    <button class="btn">Изменить пароль</button>
</form>
<h3 style="margin-top:24px">Последние заказы</h3>
<table><tr><th>№</th><th>Дата</th><th>Сумма</th><th>Статус</th><th></th></tr>
    @foreach($orders as $o)<tr><td>{{ $o->id }}</td><td>{{ $o->created_at->format('d.m.Y') }}</td><td>{{ number_format($o->total, 2, ',', ' ') }} ₽</td><td>{{ $o->status }}</td><td><a href="{{ route('orders.show',$o) }}">состав</a></td></tr>@endforeach
</table>
@endsection