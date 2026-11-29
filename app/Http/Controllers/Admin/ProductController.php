<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use App\Services\StudioConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        private StudioConfigService $configService,
        private StockService $stockService,
    ) {}

    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants']);

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($cat = $request->input('category_id')) {
            $query->where('category_id', $cat);
        }
        if ($status = $request->input('status')) {
            $query->where('is_active', $status === 'active');
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $products->getCollection()->transform(function (Product $product) {
            $product->setAttribute('stock_state', $this->stockService->catalogAvailability($product));
            $product->setAttribute('stock_targets', $this->stockService->targetsForProduct($product));

            return $product;
        });

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $initialStock = max(0, (int) ($data['stock'] ?? 0));
        unset($data['stock']);

        $product = Product::create(array_merge($data, ['stock' => 0]));

        if ($initialStock > 0) {
            $this->stockService->adjustStock(
                $product,
                'product',
                $product->id,
                'set',
                $initialStock,
                'Stok awal produk saat dibuat.',
                auth()->id(),
                'in',
                'stock_initial',
            );
        }

        ActivityLog::log('created', 'Product', $product->id, [], array_merge($data, ['stock' => $initialStock]));

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load('variants')->loadCount('variants');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $old  = $product->toArray();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $newStock = max(0, (int) ($data['stock'] ?? $product->stock));
        $oldStock = (int) $product->stock;
        unset($data['stock']);

        if (array_key_exists('image_url', $data) && $data['image_url'] !== $product->image_url) {
            $data['image_base64'] = null;
        }

        $product->update($data);

        if ($newStock !== $oldStock) {
            $this->stockService->adjustStock(
                $product,
                'product',
                $product->id,
                'set',
                $newStock,
                'Penyesuaian stok dari form edit produk.',
                auth()->id(),
                'adjustment',
            );
        }

        ActivityLog::log('updated', 'Product', $product->id, $old, array_merge($data, ['stock' => $newStock]));
        $this->configService->flushProduct($product->slug);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin menghapus produk.');
        $name = $product->name;
        $slug = $product->slug;
        ActivityLog::log('deleted', 'Product', $product->id, $product->toArray(), []);
        $product->delete();
        $this->configService->flushProduct($slug);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    public function toggleActive(Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengubah status produk.');
        $product->update(['is_active' => ! $product->is_active]);
        $this->configService->flushProduct($product->slug);
        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Produk berhasil {$status}.");
    }
}
