<?php
namespace App\Http\Controllers;
use App\Models\{Order, ProductSize};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class OrderController extends Controller
{
    public function create()
    {
        if (empty(session('cart', []))) return redirect()->route('cart.index')->withErrors(['cart' => 'Корзина пуста']);
        return view('orders.create');
    }
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return back()->withErrors(['cart' => 'Корзина пуста']);
        $user = Auth::user();
        $order = DB::transaction(function () use ($cart, $user) {
            $order = Order::create(['user_id' => $user->id, 'customer_last_name' => $user->last_name, 'customer_first_name' => $user->first_name, 'customer_middle_name' => $user->middle_name, 'status' => 'new', 'total' => 0]);
            $total = 0;
            foreach ($cart as $psId => $qty) {
                $ps = ProductSize::with('product')->lockForUpdate()->find($psId);
                if (!$ps || $ps->quantity < $qty) continue;
                $price = (float)$ps->product->price;
                $order->items()->create(['product_size_id' => $ps->id, 'quantity' => $qty, 'price' => $price]);
                $ps->decrement('quantity', $qty);
                $total += $price * $qty;
            }
            $order->update(['total' => $total]);
            return $order;
        });
        session()->forget('cart');
        return redirect()->route('orders.show', $order)->with('ok','Заказ оформлен');
    }
    public function index()
    {
        $user = Auth::user();
        $orders = $user->isStaff() ? Order::with('user')->orderByDesc('created_at')->paginate(15) : Order::where('user_id',$user->id)->orderByDesc('created_at')->paginate(15);
        return view('orders.index', compact('orders'));
    }
    public function show(Order $order)
    {
        $user = Auth::user();
        if (!$user->isStaff() && $order->user_id !== $user->id) abort(403);
        $order->load(['items.productSize.product','items.productSize.size','user']);
        return view('orders.show', compact('order'));
    }
}