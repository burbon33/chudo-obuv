@extends('layouts.app')
@section('title',$product->name)
@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('home') }}" style="display: inline-block; margin-bottom: 10px;">← Вернуться в каталог</a>
    <h2 style="margin: 0;">{{ $product->name }}</h2>
</div>

<div style="display: flex; gap: 30px; flex-wrap: wrap; align-items: flex-start;">
    <!-- Левая колонка: Фото -->
    <div class="card {{ $product->total_quantity <= 3 ? 'warn' : '' }}" style="width: 100%; max-width: 400px; flex-shrink: 0;">
        <div class="img" style="aspect-ratio: 1/1;">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="max-height: 100%; object-fit: contain;">
        </div>
        @if($product->total_quantity == 0)
            <div style="background: var(--warn); color: #fff; text-align: center; padding: 10px; font-weight: bold; font-size: 14px;">
                Нет в наличии
            </div>
        @elseif($product->total_quantity <= 3)
            <div style="background: var(--warn); color: #fff; text-align: center; padding: 10px; font-weight: bold; font-size: 14px;">
                Осталось мало! ({{ $product->total_quantity }} шт.)
            </div>
        @endif
    </div>

    <!-- Правая колонка: Информация и покупка -->
    <div style="flex: 1; min-width: 300px;">
        <div style="background: var(--bg2); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="margin-top: 0; color: var(--accent); font-size: 18px;">Характеристики</h3>
            <p style="margin-bottom: 8px;"><b>Производитель:</b> {{ $product->manufacturer->name }}</p>
            <p style="margin-bottom: 8px;"><b>Категория:</b> {{ $product->category->name }} @if($product->subcategory) / {{ $product->subcategory->name }} @endif</p>
            @if($product->composition)<p style="margin-bottom: 8px;"><b>Состав:</b> {{ $product->composition }}</p>@endif
            @if($product->description)<p style="margin-bottom: 0;"><b>Описание:</b> {{ $product->description }}</p>@endif
        </div>

        <div style="font-size: 26px; font-weight: bold; margin-bottom: 20px; color: var(--text);">
            {{ number_format($product->price, 2, ',', ' ') }} ₽
        </div>

        @auth
            <h3 style="font-size: 18px; margin-bottom: 12px;">Размерный ряд</h3>
            
            @php 
                // Берем ВСЕ размеры, которые привязаны к товару в базе, и сортируем их
                $allSizes = $product->sizes->sortBy(fn($s)=>$s->size->sort); 
            @endphp
            
            @if($allSizes->isEmpty())
                <p style="color: var(--muted);">Размеры для этой модели не указаны.</p>
            @else
                <!-- Компактная таблица со всеми размерами -->
                <table style="width: 100%; max-width: 550px; background: #fff; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                    <thead style="background: var(--bg2);">
                        <tr>
                            <th style="text-align: center; width: 80px; padding: 12px;">Размер</th>
                            <th style="text-align: center; padding: 12px;">Доступно</th>
                            <th style="text-align: right; padding: 12px 20px;">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allSizes as $ps)
                            <!-- Если количество 0, делаем строку полупрозрачной -->
                            <tr style="border-top: 1px solid var(--border); {{ $ps->quantity == 0 ? 'opacity: 0.6;' : '' }}">
                                <td style="text-align: center; font-weight: bold; font-size: 18px; color: {{ $ps->quantity > 0 ? 'var(--accent)' : 'var(--muted)' }}; padding: 10px;">
                                    {{ $ps->size->value }}
                                </td>
                                <td style="text-align: center; color: var(--muted); padding: 10px;">
                                    {{ $ps->quantity > 0 ? $ps->quantity . ' шт.' : 'Нет' }}
                                </td>
                                <td style="text-align: right; padding: 10px 20px;">
                                    @if($ps->quantity > 0)
                                        <!-- Если товар есть, показываем форму -->
                                        <form method="post" action="{{ route('cart.add') }}" style="display: inline-flex; gap: 10px; align-items: center; margin: 0;">
                                            @csrf
                                            <input type="hidden" name="product_size_id" value="{{ $ps->id }}">
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $ps->quantity }}" style="width: 70px; padding: 8px; margin: 0; text-align: center; border: 1px solid var(--border); border-radius: 4px;">
                                            <button class="btn" style="padding: 8px 16px; white-space: nowrap;">В корзину</button>
                                        </form>
                                    @else
                                        <!-- Если товара нет, пишем "Раскупили" -->
                                        <span style="color: var(--warn); font-weight: bold; font-size: 14px;">Раскупили</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @else
            <div style="background: #fff; border: 2px dashed var(--accent); padding: 20px; text-align: center; border-radius: 8px; max-width: 550px;">
                <p style="margin: 0; font-size: 16px;"><a href="{{ route('login') }}" style="font-weight: bold; color: var(--accent);">Войдите</a> в систему, чтобы увидеть наличие размеров и заказать обувь.</p>
            </div>
        @endauth
    </div>
</div>
@endsection