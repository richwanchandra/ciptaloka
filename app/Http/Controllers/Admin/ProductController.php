<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Services\StudioConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(private StudioConfigService $configService) {}
    public function index(Request $request)
    {
        $query = Product::with('category');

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

        $product = Product::create($data);

        ActivityLog::log('created', 'Product', $product->id, [], $data);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola produk.');
        $old  = $product->toArray();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if (array_key_exists('image_url', $data) && $data['image_url'] !== $product->image_url) {
            $data['image_base64'] = null;
        }

        $product->update($data);

        ActivityLog::log('updated', 'Product', $product->id, $old, $data);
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
