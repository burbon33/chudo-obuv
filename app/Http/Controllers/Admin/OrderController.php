<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Order, ProductSize};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::with('user')->withCount('items')->orderByDesc('created_at');
        if ($st = $request->get('status')) $q->where('status', $st);
        if ($s = $request->get('q')) { $q->where(fn($w) => $w->where('customer_last_name','ilike',"%$s%")->orWhere('customer_first_name','ilike',"%$s%")->orWhere('customer_middle_name','ilike',"%$s%")); }
        $orders = $q->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }
    public function create()
    {
        $sizes = \App\Models\Size::orderBy('sort')->get();
        $products = \App\Models\Product::with(['sizes.size'])->orderBy('name')->get();
        return view('admin.orders.create', compact('products','sizes'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_last_name' => ['required','string','max:80'], 'customer_first_name' => ['required','string','max:80'], 'customer_middle_name' => ['nullable','string','max:80'],
            'items' => ['required','array','min:1'], 'items.*.product_size_id' => ['required','exists:product_sizes,id'], 'items.*.quantity' => ['required','integer','min:1'],
        ]);
        DB::transaction(function () use ($data) {
            $order = Order::create(['user_id' => null, 'customer_last_name' => $data['customer_last_name'], 'customer_first_name' => $data['customer_first_name'], 'customer_middle_name' => $data['customer_middle_name'] ?? null, 'status' => 'new', 'total' => 0]);
            $total = 0;
            foreach ($data['items'] as $row) {
                $ps = ProductSize::with('product')->lockForUpdate()->find($row['product_size_id']);
                if (!$ps || $ps->quantity < $row['quantity']) continue;
                $price = (float)$ps->product->price;
                $order->items()->create(['product_size_id' => $ps->id, 'quantity' => $row['quantity'], 'price' => $price]);
                $ps->decrement('quantity', $row['quantity']); $total += $price * $row['quantity'];
            }
            $order->update(['total' => $total]);
        });
        return redirect()->route('admin.orders.index')->with('ok','Заказ добавлен');
    }
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) { $item->productSize?->increment('quantity', $item->quantity); }
            $order->delete();
        });
        return back()->with('ok','Заказ удалён');
    }
    public function edit(Order $order)
    {
        $order->load('items.productSize.product','items.productSize.size');
        return view('admin.orders.edit', compact('order'));
    }
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required','in:new,processing,completed,cancelled'], 'customer_last_name' => ['required','string','max:80'], 'customer_first_name' => ['required','string','max:80'], 'customer_middle_name' => ['nullable','string','max:80'],
        ]);
        $order->update($data);
        return redirect()->route('admin.orders.index')->with('ok','Заказ обновлён');
    }
}