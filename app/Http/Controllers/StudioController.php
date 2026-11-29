<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Design;
use App\Models\DeviceModel;
use App\Models\Product;
use App\Models\ProductPrintSide;
use App\Models\ProductVariant;
use App\Models\StudioAsset;
use App\Exceptions\InsufficientStockException;
use App\Services\StockService;
use App\Services\StudioConfigService;
use App\Services\StudioDesignStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudioController extends Controller
{
    public function __construct(
        private StudioConfigService $configService,
        private StudioDesignStorageService $storageService,
        private StockService $stockService,
    ) {}

    /**
     * API JSON aset studio aktif untuk reload dinamis setelah Admin CRUD.
     */
    public function assetsJson()
    {
        return response()->json($this->configService->getActiveAssets());
    }

    /**
     * Display 04 Studio Desain - Ciptaloka Mobile (390x844 px & Responsif)
     */
    public function index(Request $request, $product = 'kaos-redmango')
    {
        $config = $this->configService->getProductConfig($product);
        $productRecord = Product::with('variants')->findOrFail($config['product_id']);
        $assetCategories = $this->configService->getActiveAssets();

        $colors = $config['colors'];
        $selectedColor = (string) $request->query('color', $colors[0]['name'] ?? 'Putih');
        $sizes = $config['sizes'];
        $defaultSize = in_array($config['mockup_type'], ['shirt', 'hoodie'], true) ? 'L' : 'One Size';
        $selectedSize = (string) $request->query('size', $defaultSize);

        $selectedVariant = $productRecord->variants
            ->first(fn ($variant) => $variant->color_name === $selectedColor
                && ($sizes === [] || $variant->size === $selectedSize))
            ?? $productRecord->variants->first(fn ($variant) => $variant->color_name === $selectedColor)
            ?? $productRecord->variants->first();

        $deviceModels = $config['device_models'];
        $selectedDeviceId = $request->integer('device_model') ?: ($deviceModels[0]['id'] ?? null);

        $activePrintSide = $config['print_sides'][0];

        return view('pages.studio', [
            'product' => $productRecord,
            'productSlug' => $config['slug'],
            'productName' => $config['name'],
            'productSpec' => $config['material'],
            'printArea' => $config['print_area_spec'],
            'previewType' => $config['mockup_type'],
            'isCustomizable' => $config['is_customizable'],
            'requiresDeviceModel' => $config['requires_device_model'],
            'colors' => $colors,
            'sizes' => $sizes,
            'printSides' => $config['print_sides'],
            'deviceModels' => $deviceModels,
            'selectedDeviceId' => $selectedDeviceId,
            'assetCategories' => $assetCategories,
            'safeArea' => array_merge([
                'classes' => '',
                'label' => $activePrintSide['label'],
                'detail' => $activePrintSide['description'] ?? '',
                'side' => $activePrintSide['label'],
            ], $this->safeAreaMeta($config['mockup_type'])),
            'selectedVariant' => $selectedVariant,
            'selectedColor' => $selectedVariant?->color_name ?? ($colors[0]['name'] ?? 'Putih'),
            'selectedSize' => $selectedVariant?->size ?? $selectedSize,
            'selectedColorHex' => $selectedVariant?->color_hex ?? ($colors[0]['hex'] ?? '#FFFFFF'),
            'variantStocks' => $config['variants'],
            'stockTracked' => (bool) $productRecord->track_stock,
            'productStock' => (int) $productRecord->stock,
            'productLowStockThreshold' => (int) $productRecord->low_stock_threshold,
        ]);
    }

    /**
     * Display 13 Pratinjau & Simpan Desain
     */
    public function preview(Request $request)
    {
        $slug = $request->query('product', 'kaos-redmango');
        $config = $this->configService->getProductConfig($slug);
        $productRecord = Product::with('variants')->findOrFail($config['product_id']);

        $design = null;
        if ($request->filled('design')) {
            $design = Design::with(['product', 'deviceModel'])
                ->whereKey($request->integer('design'))
                ->where('product_id', $productRecord->id)
                ->first();
        }

        $metadata = $design?->metadata ?? [];
        $selectedVariant = isset($metadata['product_variant_id'])
            ? ProductVariant::find($metadata['product_variant_id'])
            : $productRecord->variants->first();

        $colors = $config['colors'];
        $selectedColor = $metadata['product_color_name']
            ?? $selectedVariant?->color_name
            ?? ($colors[0]['name'] ?? 'Putih');
        $selectedColorHex = $metadata['product_color_hex']
            ?? $selectedVariant?->color_hex
            ?? ($colors[0]['hex'] ?? '#FFFFFF');
        $selectedSize = $metadata['product_size'] ?? $selectedVariant?->size ?? null;

        $activePrintSide = $config['print_sides'][0];

        return view('pages.studio-preview', [
            'product' => $productRecord,
            'productSlug' => $config['slug'],
            'previewType' => $config['mockup_type'],
            'colors' => $colors,
            'printSide' => $activePrintSide,
            'safeArea' => array_merge([
                'classes' => '',
                'label' => $activePrintSide['label'],
                'side' => $activePrintSide['label'],
            ], $this->safeAreaMeta($config['mockup_type'])),
            'design' => $design,
            'selectedVariant' => $selectedVariant,
            'selectedColor' => $selectedColor,
            'selectedColorHex' => $selectedColorHex,
            'selectedSize' => $selectedSize,
        ]);
    }

    /**
     * Simpan desain ke `designs` + immutable snapshot ke `carts` / `cart_items`.
     */
    public function save(Request $request)
    {
        $validated = $request->validate([
            'product' => ['required', 'exists:products,slug'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'device_model_id' => ['nullable', 'integer', 'exists:device_models,id'],
            'print_side_id' => ['nullable', 'integer', 'exists:product_print_sides,id'],
            'selected_color' => ['nullable', 'string', 'max:100'],
            'selected_size' => ['nullable', 'string', 'max:50'],
            'custom_text' => ['nullable', 'string', 'max:500'],
            'text_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_family' => ['nullable', 'string', 'max:60'],
            'clipart' => ['nullable', 'string', 'max:40'],
            'studio_asset_id' => ['nullable', 'integer', 'exists:studio_assets,id'],
            'pos_x' => ['nullable', 'numeric', 'between:0,100'],
            'pos_y' => ['nullable', 'numeric', 'between:0,100'],
            'rotation' => ['nullable', 'integer', 'between:-360,360'],
            'scale' => ['nullable', 'numeric', 'between:0.3,3'],
            'crop_ratio' => ['nullable', 'string', 'max:20'],
            'customization_notes' => ['nullable', 'string', 'max:500'],
            'preview_data_url' => ['nullable', 'string'],
            'uploaded_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:25600'],
            'submit_action' => ['nullable', 'in:preview,cart'],
        ]);

        $product = Product::active()->with(['variants', 'printSides'])->where('slug', $validated['product'])->firstOrFail();

        if (! $product->is_customizable) {
            throw ValidationException::withMessages(['product' => 'Produk ini tidak mendukung kustomisasi studio.']);
        }

        $side = null;
        if (! empty($validated['print_side_id'])) {
            $side = ProductPrintSide::where('product_id', $product->id)->where('is_active', true)->find($validated['print_side_id']);
        }
        $side ??= $product->printSides->where('is_active', true)->first();

        $variant = null;
        if (! empty($validated['variant_id'])) {
            $variant = ProductVariant::whereKey($validated['variant_id'])->where('product_id', $product->id)->first();

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Varian yang dipilih tidak tersedia untuk produk ini.',
                ]);
            }
        }
        if (! $variant && ! empty($validated['selected_color'])) {
            $variant = $product->variants
                ->first(fn ($v) => $v->color_name === $validated['selected_color']
                    && (empty($validated['selected_size']) || $v->size === $validated['selected_size']))
                ?? $product->variants->first(fn ($v) => $v->color_name === $validated['selected_color']);
        }
        $variant ??= $product->variants->first();

        $deviceModel = null;
        if ($product->requires_device_model) {
            $deviceModel = DeviceModel::where('is_active', true)->find($validated['device_model_id'] ?? 0);
            if (! $deviceModel) {
                throw ValidationException::withMessages([
                    'device_model_id' => 'Silakan pilih merek dan tipe HP untuk produk casing ini.',
                ]);
            }
        } elseif (! empty($validated['device_model_id'])) {
            $deviceModel = DeviceModel::where('is_active', true)->find($validated['device_model_id']);
        }

        // Cek stok sebelum file desain disimpan agar tidak ada upload yatim saat stok habis.
        try {
            $this->stockService->assertAvailable($product, $variant, $deviceModel, 1);
        } catch (InsufficientStockException $e) {
            throw ValidationException::withMessages([
                'variant_id' => $e->getMessage(),
            ]);
        }

        $config = $this->configService->getProductConfig($product->slug);
        $fallbackColor = collect($config['colors'])->firstWhere('name', $validated['selected_color'] ?? '')
            ?? ($config['colors'][0] ?? ['name' => 'Putih', 'hex' => '#FFFFFF']);
        $colorName = $variant?->color_name ?? ($validated['selected_color'] ?: $fallbackColor['name']);
        $colorHex = $variant?->color_hex ?? $fallbackColor['hex'];
        $sizeName = $variant?->size ?? ($validated['selected_size'] ?? null);

        // 1. Validasi & simpan raw high-res upload ke user-designs/raw/
        $rawMeta = null;
        if ($request->hasFile('uploaded_image')) {
            $minW = $side?->min_image_width_px ?? 300;
            $minH = $side?->min_image_height_px ?? 300;
            $rawMeta = $this->storageService->storeRawCustomerImage($request->file('uploaded_image'), $minW, $minH);
        }

        // 2. Simpan rendered canvas preview ke user-designs/previews/
        $previewRelativePath = ! empty($validated['preview_data_url'])
            ? $this->storageService->storePreviewDataUrl($validated['preview_data_url'])
            : null;
        $previewUrl = $previewRelativePath ? '/storage/' . $previewRelativePath : ($rawMeta['url'] ?? null);

        // 3. Ambil snapshot StudioAsset jika dipilih
        $studioAssetSnapshot = null;
        if (! empty($validated['studio_asset_id'])) {
            $asset = StudioAsset::find($validated['studio_asset_id']);
            if ($asset) {
                $studioAssetSnapshot = [
                    'id' => $asset->id,
                    'title' => $asset->title,
                    'type' => $asset->type,
                    'file_url' => $asset->file_url,
                    'file_path' => $asset->file_path,
                ];
            }
        }

        $designSnapshot = [
            'side_key' => $side?->side_key ?? 'depan',
            'side_label' => $side?->label ?? $product->print_area_spec,
            'custom_text' => $validated['custom_text'] ?? null,
            'text_color' => $validated['text_color'] ?? '#F26B45',
            'font_family' => $validated['font_family'] ?? 'Inter',
            'clipart' => $validated['clipart'] ?? null,
            'studio_asset' => $studioAssetSnapshot,
            'pos_x' => (float) ($validated['pos_x'] ?? 50),
            'pos_y' => (float) ($validated['pos_y'] ?? 50),
            'rotation' => (int) ($validated['rotation'] ?? 0),
            'scale' => (float) ($validated['scale'] ?? 1),
            'crop_ratio' => $validated['crop_ratio'] ?? 'free',
            'raw_meta' => $rawMeta,
            'uploaded_image_url' => $rawMeta['url'] ?? null,
        ];

        $productSnapshot = [
            'name' => $product->name,
            'slug' => $product->slug,
            'mockup_type' => $config['mockup_type'],
            'color_name' => $colorName,
            'color_hex' => $colorHex,
            'size' => $sizeName,
            'material' => $product->material,
            'device_brand' => $deviceModel?->brand,
            'device_model' => $deviceModel?->model_name,
            'side_label' => $side?->label ?? $product->print_area_spec,
            'unit_price' => (int) $product->base_price + (int) ($variant?->additional_price ?? 0) + (int) ($deviceModel?->additional_price ?? 0) + (int) ($side?->extra_price ?? 0),
        ];

        $design = DB::transaction(function () use (
            $request, $product, $variant, $deviceModel, $side,
            $validated, $colorName, $colorHex, $sizeName,
            $rawMeta, $previewRelativePath, $previewUrl,
            $studioAssetSnapshot, $designSnapshot, $productSnapshot
        ) {
            $design = Design::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'device_model_id' => $deviceModel?->id,
                'title' => 'Kreasi ' . $product->name,
                'preview_image_url' => $previewUrl,
                'raw_file_path' => $rawMeta['path'] ?? null,
                'preview_file_path' => $previewRelativePath,
                'custom_text' => $validated['custom_text'] ?? null,
                'text_color' => $validated['text_color'] ?? '#F26B45',
                'side' => $side?->side_key ?? 'depan',
                'rotation' => (int) ($validated['rotation'] ?? 0),
                'scale' => (float) ($validated['scale'] ?? 1),
                'metadata' => array_merge($designSnapshot, [
                    'product_variant_id' => $variant?->id,
                    'product_color_name' => $colorName,
                    'product_color_hex' => $colorHex,
                    'product_size' => $sizeName,
                    'device_brand' => $deviceModel?->brand,
                    'device_model' => $deviceModel?->model_name,
                    'studio_asset' => $studioAssetSnapshot,
                    'canvas_preview_url' => $previewUrl,
                    'customization_notes' => $validated['customization_notes'] ?? null,
                ]),
            ]);

            // Simpan atau perbarui item snapshot ke tabel `carts` & `cart_items`
            $cart = $this->resolveCart($request);
            $cart->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'device_model_id' => $deviceModel?->id,
                'design_id' => $design->id,
                'quantity' => 1,
                'product_snapshot' => $productSnapshot,
                'design_snapshot' => $designSnapshot,
                'raw_file_path' => $rawMeta['path'] ?? null,
                'preview_image_path' => $previewRelativePath,
                'customization_notes' => $validated['customization_notes'] ?? null,
            ]);

            return $design;
        });

        session(['latest_design_id' => $design->id]);

        if (($validated['submit_action'] ?? 'preview') === 'cart') {
            return redirect()->route('cart.index', ['design' => $design->id])
                ->with('success', 'Desain kustom disimpan ke keranjang.');
        }

        return redirect()->route('studio.preview', [
            'product' => $product->slug,
            'design' => $design->id,
        ]);
    }

    /**
     * Label area cetak yang stabil untuk kebutuhan QA/automation (data attributes).
     *
     * @return array{data_label: string, data_side: string}
     */
    private function safeAreaMeta(string $previewType): array
    {
        [$label, $side] = match ($previewType) {
            'mug' => ['Area Cetak Muka', 'Muka Mug'],
            'tote' => ['Area Cetak Tas', 'Sisi Depan Tas'],
            'hoodie' => ['Area Cetak Torso', 'Sisi Depan'],
            'phone-case' => ['Area Cetak Belakang', 'Panel Belakang'],
            'tumbler' => ['Area Cetak Badan', 'Badan Utama'],
            default => ['Area Cetak A3', 'Sisi Depan'],
        };

        return ['data_label' => $label, 'data_side' => $side];
    }

    private function resolveCart(Request $request): Cart
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        $token = session('cart_token');
        if (! $token) {
            $token = (string) Str::uuid();
            session(['cart_token' => $token]);
        }

        return Cart::firstOrCreate(['session_token' => $token]);
    }
}
