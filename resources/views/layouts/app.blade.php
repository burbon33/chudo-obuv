<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>@yield('title', 'Чудо Обувь') — {{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<style>
:root{ 
    --bg:#FFFFFF; 
    --bg2:#D2F6E7; 
    --accent:#70B2AF; 
    --warn:#FF8080; 
    --text:#243534; 
    --muted:#6b7a79; 
    --border:#d8e6e3; 
}
*{box-sizing:border-box} 
html,body{margin:0;padding:0;font-family:'Calibri','Segoe UI',sans-serif;background:var(--bg);color:var(--text);font-size:16px}
a{color:var(--accent);text-decoration:none} 
a:hover{text-decoration:underline}
header{background:var(--bg2);padding:12px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
header .brand{display:flex;align-items:center;gap:12px} 
header .brand img{height:48px;width:auto} 
header .brand h1{margin:0;font-size:20px}
nav a{margin:0 8px} 
main{max-width:1200px;margin:24px auto;padding:0 16px} 
h2{margin-top:0}
.btn{display:inline-block;padding:8px 16px;background:var(--accent);color:#fff;border:0;border-radius:6px;cursor:pointer;font-family:inherit;font-size:15px}
.btn:hover{opacity:.9;text-decoration:none} 
.btn.secondary{background:var(--bg2);color:var(--text)} 
.btn.danger{background:var(--warn);color:#fff}
.btn-link{background:transparent;color:var(--accent);border:0;cursor:pointer;padding:0;font:inherit}
.flash{background:var(--bg2);padding:10px 14px;border-radius:6px;margin-bottom:16px;border-left:4px solid var(--accent)}
.errors{background:#ffecec;padding:10px 14px;border-radius:6px;margin-bottom:16px;border-left:4px solid var(--warn);color:#b22} 
.errors ul{margin:0;padding-left:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
.card{background:#fff;border:1px solid var(--border);border-radius:8px;overflow:hidden;display:flex;flex-direction:column}
.card.warn{background:var(--warn);border-color:var(--warn)}
.card .img{aspect-ratio:1/1;background:#f2f8f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
.card .img img{width:100%;height:100%;object-fit:contain;mix-blend-mode: multiply;}
.card .body{padding:12px} 
.card h3{margin:0 0 6px;font-size:17px} 
.card .meta{font-size:14px;color:var(--muted)}
.card .price{font-weight:600;color:var(--text);margin-top:6px} 
.card .sizes{font-size:13px;color:var(--muted);margin-top:6px}
.filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;margin-bottom:18px;background:var(--bg2);padding:14px;border-radius:8px}
.filters label{display:block;font-size:13px;margin-bottom:4px;color:var(--muted)}
.filters input,.filters select{width:100%;padding:6px 8px;border:1px solid var(--border);border-radius:4px;font:inherit;background:#fff}
table{width:100%;border-collapse:collapse} 
th,td{padding:8px 10px;border-bottom:1px solid var(--border);text-align:left;vertical-align:top}
th{background:var(--bg2);font-weight:600} 
form .row{margin-bottom:12px} 
form label{display:block;margin-bottom:4px;font-size:14px}
form input,form select,form textarea{width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:4px;font:inherit;background:#fff}
.form-narrow{max-width:520px} 
.badge{display:inline-block;padding:2px 8px;border-radius:10px;background:var(--bg2);font-size:12px}
.badge.warn{background:var(--warn);color:#fff}

/* --- ФИКС И ОФОРМЛЕНИЕ ПАГИНАЦИИ --- */
nav[role="navigation"] svg {
    width: 16px !important;
    height: 16px !important;
    display: inline-block !important;
    vertical-align: middle;
}
nav[role="navigation"] > div:first-child {
    display: none; /* скрываем текст "Showing 1 to 12..." */
}
nav[role="navigation"] a, 
nav[role="navigation"] span[aria-current="page"] > span,
nav[role="navigation"] span.cursor-default {
    display: inline-block;
    padding: 6px 12px;
    margin: 2px;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: #fff;
    color: var(--text);
    font-size: 14px;
    text-decoration: none;
}
nav[role="navigation"] a:hover {
    background: var(--bg2);
    text-decoration: none;
}
nav[role="navigation"] span[aria-current="page"] > span {
    background: var(--accent);
    color: #fff;
    border-color: var(--accent);
}
</style>
@stack('head')
</head>
<body>
<header>
    <div class="brand">
        <img src="{{ asset('img/logo.png') }}" alt="Чудо Обувь">
        <h1><a href="{{ route('home') }}" style="color:inherit">Чудо Обувь</a></h1>
    </div>
    <nav>
        <a href="{{ route('home') }}">Каталог</a>
        @auth
            <a href="{{ route('cart.index') }}">Корзина ({{ array_sum(session('cart',[])) }})</a>
            <a href="{{ route('orders.index') }}">Заказы</a>
            <a href="{{ route('profile.show') }}">{{ auth()->user()->full_name }}</a>
            @if(auth()->user()->isStaff()) 
                <a href="{{ route('admin.orders.index') }}">Админка</a> 
            @endif
            <form method="post" action="{{ route('logout') }}" style="display:inline">
                @csrf 
                <button class="btn-link">Выйти</button>
            </form>
        @else
            <a href="{{ route('login') }}">Вход</a>
        @endauth
    </nav>
</header>
<main>
    @if(session('ok'))
        <div class="flash">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>