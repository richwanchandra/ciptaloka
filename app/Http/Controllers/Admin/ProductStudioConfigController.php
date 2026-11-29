<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DeviceModel;
use App\Models\Product;
use App\Models\ProductPrintSide;
use App\Models\ProductVariant;
use App\Services\StockService;
use App\Services\StudioConfigService;
use Illuminate\Http\Request;

class ProductStudioConfigController extends Controller
{
    public function __construct(
        private StudioConfigService $configService,
        private StockService $stockService,
    ) {}

    public function edit(Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $product->load(['printSides', 'variants', 'deviceModels']);
        $allDevices = DeviceModel::orderBy('brand')->orderBy('model_name')->get();

        return view('admin.products.studio-config', compact('product', 'allDevices'));
    }

    public function update(Request $request, Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'is_customizable' => 'boolean',
            'requires_device_model' => 'boolean',
            'mockup_type' => 'required|in:shirt,hoodie,mug,tote,phone-case,tumbler,photo-print',
            'device_model_ids' => 'nullable|array',
            'device_model_ids.*' => 'exists:device_models,id',
        ]);

        $old = $product->only(['is_customizable', 'requires_device_model', 'mockup_type']);
        $product->update([
            'is_customizable' => $request->boolean('is_customizable', false),
            'requires_device_model' => $request->boolean('requires_device_model', false),
            'mockup_type' => $data['mockup_type'],
        ]);

        $product->deviceModels()->sync($data['device_model_ids'] ?? []);

        ActivityLog::log('updated', 'ProductStudioConfig', $product->id, $old, $data);
        $this->configService->flushProduct($product->slug);

        return back()->with('success', "Konfigurasi Studio untuk \"{$product->name}\" diperbarui & tersinkron ke Frontend.");
    }

    public function storePrintSide(Request $request, Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'side_key' => 'required|string|max:40',
            'label' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'area_top_pct' => 'required|numeric|between:0,90',
            'area_left_pct' => 'required|numeric|between:0,90',
            'area_width_pct' => 'required|numeric|between:5,100',
            'area_height_pct' => 'required|numeric|between:5,100',
            'min_image_width_px' => 'required|integer|min:100|max:10000',
            'min_image_height_px' => 'required|integer|min:100|max:10000',
            'extra_price' => 'nullable|integer|min:0',
        ]);

        $side = $product->printSides()->create(array_merge($data, [
            'extra_price' => $data['extra_price'] ?? 0,
            'is_active' => true,
        ]));

        ActivityLog::log('created', 'ProductPrintSide', $side->id, [], $side->toArray());
        $this->configService->flushProduct($product->slug);

        return back()->with('success', "Area cetak \"{$side->label}\" berhasil ditambahkan.");
    }

    public function togglePrintSide(Product $product, ProductPrintSide $printSide)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        abort_unless($printSide->product_id === $product->id, 404);
        $printSide->update(['is_active' => ! $printSide->is_active]);
        $this->configService->flushProduct($product->slug);

        return back()->with('success', 'Status area cetak diperbarui.');
    }

    public function storeVariant(Request $request, Product $product)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'color_name' => 'required|string|max:60',
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'size' => 'required|string|max:30',
            'stock' => 'required|integer|min:0|max:1000000',
            'low_stock_threshold' => 'nullable|integer|min:0|max:1000000',
            'additional_price' => 'nullable|integer|min:0',
        ]);

        $initialStock = (int) $data['stock'];

        $variant = $product->variants()->create([
            'color_name' => $data['color_name'],
            'color_hex' => $data['color_hex'],
            'size' => $data['size'],
            'stock' => 0,
            'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
            'additional_price' => $data['additional_price'] ?? 0,
            'sku' => strtoupper(substr($product->slug, 0, 3) . '-' . $data['color_name'] . '-' . $data['size']),
        ]);

        if ($initialStock > 0) {
            $this->stockService->adjustStock(
                $product,
                'variant',
                $variant->id,
                'set',
                $initialStock,
                'Stok awal varian saat dibuat.',
                auth()->id(),
                'in',
                'stock_initial',
            );
        }

        ActivityLog::log('created', 'ProductVariant', $variant->id, [], array_merge($variant->toArray(), ['stock' => $initialStock]));
        $this->configService->flushProduct($product->slug);

        return back()->with('success', "Varian {$variant->color_name} ({$variant->size}) ditambahkan.");
    }

    public function destroyVariant(Product $product, ProductVariant $variant)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        abort_unless($variant->product_id === $product->id, 404);
        $variant->delete();
        $this->configService->flushProduct($product->slug);

        return back()->with('success', 'Varian produk dihapus.');
    }
}
