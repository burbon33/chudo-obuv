<?php
namespace App\Http\Controllers;
use App\Models\{Product, Category, Subcategory, Manufacturer, Size};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::query()->with(['manufacturer','category','subcategory','sizes.size'])->withSum('sizes as total_quantity', 'quantity');
        if (Auth::check()) {
            if ($s = $request->get('q')) { $q->where(fn($w) => $w->where('name','ilike',"%$s%")->orWhere('description','ilike',"%$s%")); }
            if ($v = $request->get('category_id'))     $q->where('category_id', $v);
            if ($v = $request->get('subcategory_id'))  $q->where('subcategory_id', $v);
            if ($v = $request->get('manufacturer_id')) $q->where('manufacturer_id', $v);
            if ($v = $request->get('size_id')) { $q->whereHas('sizes', fn($w) => $w->where('size_id',$v)->where('quantity','>',0)); }
            if ($request->boolean('only_available')) { $q->whereHas('sizes', fn($w) => $w->where('quantity','>',0)); }
            $sort = $request->get('sort', 'name');
            $dir  = $request->get('dir') === 'desc' ? 'desc' : 'asc';
            if (!in_array($sort, ['name','price','created_at','total_quantity'], true)) $sort = 'name';
            $q->orderBy($sort, $dir);
        } else { $q->orderBy('name'); }

        $products      = $q->paginate(12)->withQueryString();
        $categories    = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();
        $sizes         = Size::orderBy('sort')->get();
        return view('products.index', compact('products','categories','subcategories','manufacturers','sizes'));
    }

    public function show(Product $product)
    {
        $product->load(['manufacturer','category','subcategory','sizes.size']);
        return view('products.show', compact('product'));
    }
}