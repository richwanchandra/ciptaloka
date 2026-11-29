<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DeviceModel;
use App\Models\Product;
use App\Services\StockService;
use App\Services\StudioConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceModelController extends Controller
{
    public function __construct(
        private StudioConfigService $configService,
        private StockService $stockService,
    ) {}

    public function index(Request $request)
    {
        $query = DeviceModel::with('products');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model_name', 'like', "%{$search}%");
            });
        }
        if ($brand = $request->input('brand')) {
            $query->where('brand', $brand);
        }

        $devices = $query->orderBy('brand')->orderBy('model_name')->paginate(20)->withQueryString();
        $brands = DeviceModel::select('brand')->distinct()->orderBy('brand')->pluck('brand');
        $customProducts = Product::where('requires_device_model', true)->orWhere('mockup_type', 'phone-case')->get();

        return view('admin.device-models.index', compact('devices', 'brands', 'customProducts'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'brand' => 'required|string|max:60',
            'model_name' => 'required|string|max:120',
            'additional_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0|max:1000000',
            'low_stock_threshold' => 'nullable|integer|min:0|max:1000000',
            'camera_mask' => 'nullable|image|mimes:png,webp|max:2048',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $maskPath = $request->hasFile('camera_mask')
            ? $request->file('camera_mask')->store('products/masks', 'public')
            : null;

        $slug = Str::slug($data['brand'] . '-' . $data['model_name']);
        if (DeviceModel::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $initialStock = (int) $data['stock'];

        $device = DeviceModel::create([
            'brand' => $data['brand'],
            'model_name' => $data['model_name'],
            'slug' => $slug,
            'camera_mask_path' => $maskPath,
            'additional_price' => $data['additional_price'] ?? 0,
            'stock' => 0,
            'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
            'is_active' => true,
        ]);

        if (! empty($data['product_ids'])) {
            $device->products()->sync($data['product_ids']);
        }

        if ($initialStock > 0) {
            $contextProduct = ! empty($data['product_ids'])
                ? Product::find($data['product_ids'][0])
                : null;

            $this->stockService->adjustStock(
                $contextProduct,
                'device',
                $device->id,
                'set',
                $initialStock,
                'Stok awal tipe perangkat saat dibuat.',
                auth()->id(),
                'in',
                'stock_initial',
            );
        }

        ActivityLog::log('created', 'DeviceModel', $device->id, [], array_merge($device->toArray(), ['stock' => $initialStock]));
        $this->configService->flushAllProducts();

        return back()->with('success', "Tipe perangkat \"{$device->brand} {$device->model_name}\" ditambahkan.");
    }

    public function toggle(DeviceModel $deviceModel)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $deviceModel->update(['is_active' => ! $deviceModel->is_active]);
        $this->configService->flushAllProducts();

        return back()->with('success', 'Status tipe perangkat diperbarui di Studio.');
    }

    public function destroy(DeviceModel $deviceModel)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $label = "{$deviceModel->brand} {$deviceModel->model_name}";
        ActivityLog::log('deleted', 'DeviceModel', $deviceModel->id, $deviceModel->toArray(), []);
        $deviceModel->delete();
        $this->configService->flushAllProducts();

        return back()->with('success', "Tipe perangkat \"{$label}\" dihapus.");
    }
}
