<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Product, Category, Subcategory, Manufacturer, Size, ProductSize};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['manufacturer','category'])->withSum('sizes as total_quantity','quantity')->orderByDesc('id')->paginate(20);
        return view('admin.products.index', compact('products'));
    }
    public function create() { return view('admin.products.form', $this->refs() + ['product' => new Product()]); }
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        DB::transaction(function () use ($data, $request) {
            if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('products','public');
            $product = Product::create($data);
            $this->syncSizes($product, $request->input('sizes', []));
        });
        return redirect()->route('admin.products.index')->with('ok','Товар создан');
    }
    public function edit(Product $product) { $product->load('sizes'); return view('admin.products.form', $this->refs() + compact('product')); }
    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request);
        DB::transaction(function () use ($data, $request, $product) {
            if ($request->hasFile('image')) {
                if ($product->image_path) Storage::disk('public')->delete($product->image_path);
                $data['image_path'] = $request->file('image')->store('products','public');
            }
            $product->update($data);
            $this->syncSizes($product, $request->input('sizes', []));
        });
        return redirect()->route('admin.products.index')->with('ok','Товар обновлён');
    }
    public function destroy(Product $product)
    {
        if ($product->image_path) Storage::disk('public')->delete($product->image_path);
        $product->delete();
        return back()->with('ok','Товар удалён');
    }
    private function refs(): array
    {
        return ['categories' => Category::orderBy('name')->get(), 'subcategories' => Subcategory::orderBy('name')->get(), 'manufacturers' => Manufacturer::orderBy('name')->get(), 'sizes' => Size::orderBy('sort')->get()];
    }
    private function validateData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required','exists:categories,id'], 'subcategory_id' => ['nullable','exists:subcategories,id'], 'manufacturer_id' => ['required','exists:manufacturers,id'],
            'name' => ['required','string','max:200'], 'composition' => ['nullable','string'], 'description' => ['nullable','string'], 'price' => ['required','numeric','min:0'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);
    }
    private function syncSizes(Product $product, array $rows): void
    {
        foreach ($rows as $sizeId => $qty) {
            $qty = (int) $qty; if ($qty < 0) $qty = 0;
            ProductSize::updateOrCreate(['product_id' => $product->id, 'size_id' => $sizeId], ['quantity' => $qty]);
        }
    }
}