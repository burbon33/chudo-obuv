@extends('layouts.app')
@section('title','Новый заказ')
@section('content')
<h2>Новый заказ</h2>
<form method="post" action="{{ route('admin.orders.store') }}">
    @csrf
    <h3>Клиент</h3>
    <div class="row"><label>Фамилия</label><input name="customer_last_name" required></div>
    <div class="row"><label>Имя</label><input name="customer_first_name" required></div>
    <div class="row"><label>Отчество</label><input name="customer_middle_name"></div>
    <h3>Позиции</h3>
    <div id="items">
        <div class="item" style="display:flex;gap:8px;margin-bottom:8px">
            <select name="items[0][product_size_id]" required style="flex:2">
                <option value="">— выберите товар и размер —</option>
                @foreach($products as $p) @foreach($p->sizes as $ps) @if($ps->quantity > 0)
                    <option value="{{ $ps->id }}">{{ $p->name }} — размер {{ $ps->size->value }} ({{ $ps->quantity }} шт., {{ number_format($p->price,2,',',' ') }} ₽)</option>
                @endif @endforeach @endforeach
            </select>
            <input type="number" name="items[0][quantity]" min="1" value="1" required style="width:100px">
        </div>
    </div>
    <button type="button" class="btn secondary" onclick="addRow()">+ Ещё позиция</button>
    <div style="margin-top:16px"><button class="btn">Создать заказ</button></div>
</form>
<script>
let idx = 1;
function addRow() {
    const wrap = document.getElementById('items'); const src = wrap.querySelector('.item'); const copy = src.cloneNode(true);
    copy.querySelectorAll('select,input').forEach(el => { el.name = el.name.replace(/\[\d+\]/, '['+idx+']'); if (el.tagName === 'INPUT') el.value = 1; else el.selectedIndex = 0; });
    wrap.appendChild(copy); idx++;
}
</script>
@endsection