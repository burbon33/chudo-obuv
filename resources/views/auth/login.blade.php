@extends('layouts.app')
@section('title','Вход')
@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 50vh; margin-top: 20px;">
    <div style="width: 100%; max-width: 400px; padding: 30px; background: #fff; border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <h2 style="text-align: center; margin-bottom: 24px;">Вход в систему</h2>
        
        <form method="post" action="{{ route('login') }}">
            @csrf
            
            <div class="row">
                <label>Логин, e-mail или телефон</label>
                <input name="identifier" value="{{ old('identifier') }}" required>
            </div>
            
            <div class="row">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 20px;">
                <input type="checkbox" name="remember" style="width: auto; margin: 0;"> 
                Запомнить меня
            </label>
            
            <div class="row">
                <button class="btn" style="width: 100%; font-size: 16px; padding: 10px;">Войти</button>
            </div>
        </form>
    </div>
</div>
@endsection