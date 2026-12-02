<?php
namespace App\Http\Controllers;
use App\Models\ProductSize;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(): array { return session('cart', []); }
    private function save(array $c): void { session(['cart' => $c]); }

    public function index()
    {
        $items = []; $total = 0;
        foreach ($this->cart() as $id => $qty) {
            $ps = ProductSize::with(['product','size'])->find($id);
            if (!$ps) continue;
            $sum = (float)$ps->product->price * $qty;
            $total += $sum;
            $items[] = ['ps' => $ps, 'qty' => $qty, 'sum' => $sum];
        }
        return view('cart.index', compact('items','total'));
    }
    public function add(Request $request)
    {
        $data = $request->validate(['product_size_id' => ['required','exists:product_sizes,id'], 'quantity' => ['required','integer','min:1']]);
        $ps = ProductSize::findOrFail($data['product_size_id']);
        if ($ps->quantity < $data['quantity']) return back()->withErrors(['quantity' => 'Недостаточно на складе']);
        $cart = $this->cart();
        $cart[$ps->id] = ($cart[$ps->id] ?? 0) + $data['quantity'];
        if ($cart[$ps->id] > $ps->quantity) $cart[$ps->id] = $ps->quantity;
        $this->save($cart);
        return redirect()->route('cart.index')->with('ok','Добавлено в корзину');
    }
    public function update(Request $request)
    {
        $data = $request->validate(['items' => ['required','array'], 'items.*' => ['integer','min:0']]);
        $cart = $this->cart();
        foreach ($data['items'] as $id => $qty) {
            if ($qty <= 0) { unset($cart[$id]); continue; }
            $ps = ProductSize::find($id);
            if ($ps) $cart[$id] = min((int)$qty, $ps->quantity);
        }
        $this->save($cart);
        return back()->with('ok','Корзина обновлена');
    }
        
    public function remove($id)
    {
        $cart = $this->cart(); unset($cart[$id]); $this->save($cart);
        return back()->with('ok','Удалено');
    }
}