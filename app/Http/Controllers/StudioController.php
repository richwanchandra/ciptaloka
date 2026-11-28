<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Design;
use App\Models\ProductVariant;

class StudioController extends Controller
{
    /**
     * Display 04 Studio Desain - Ciptaloka Mobile (Figma Frame 102:1557)
     */
    public function index(Request $request, $product = 'kaos-redmango')
    {
        $productRecord = Product::active()
            ->with('variants')
            ->where('slug', $product)
            ->firstOrFail();

        $colors = $this->colorPalette($productRecord);
        $selectedColor = (string) $request->query('color', $colors[0]['name'] ?? 'Putih');
        $availableSizes = $this->sizes($productRecord->slug);
        $defaultSize = in_array($productRecord->slug, ['kaos-redmango', 'hoodie-jumper'], true) ? 'L' : 'One Size';
        $selectedSize = (string) $request->query('size', $defaultSize);
        $selectedVariant = $productRecord->variants
            ->first(fn ($variant) => $variant->color_name === $selectedColor
                && (!$this->sizes($productRecord->slug) || $variant->size === $selectedSize));

        if (!$selectedVariant) {
            $selectedVariant = $productRecord->variants
                ->first(fn ($variant) => $variant->color_name === $selectedColor)
                ?? $productRecord->variants->first();
        }

        return view('pages.studio', [
            'product' => $productRecord,
            'productSlug' => $productRecord->slug,
            'productName' => $productRecord->name,
            'productSpec' => $productRecord->material,
            'printArea' => $productRecord->print_area_spec,
            'previewType' => $this->previewType($productRecord->slug),
            'colors' => $colors,
            'sizes' => $this->sizes($productRecord->slug),
            'safeArea' => $this->safeArea($productRecord->slug),
            'selectedVariant' => $selectedVariant,
            'selectedColor' => $selectedVariant?->color_name ?? ($colors[0]['name'] ?? 'Putih'),
            'selectedSize' => $selectedVariant?->size ?? $selectedSize,
            'selectedColorHex' => $selectedVariant?->color_hex ?? ($colors[0]['hex'] ?? '#FFFFFF'),
        ]);
    }

    /**
     * Display 13 Pratinjau & Simpan Desain (Figma Frame 167:6796)
     */
    public function preview(Request $request)
    {
        $slug = $request->query('product', 'kaos-redmango');
        $productRecord = Product::active()
            ->with('variants')
            ->where('slug', $slug)
            ->firstOrFail();
        $design = null;
        if ($request->filled('design')) {
            $design = Design::with('product')
                ->whereKey($request->integer('design'))
                ->where('product_id', $productRecord->id)
                ->first();
        }
        $metadata = $design?->metadata ?? [];
        $selectedVariant = null;
        if ($design && isset($metadata['product_variant_id'])) {
            $selectedVariant = ProductVariant::find($metadata['product_variant_id']);
        }
        $selectedVariant ??= $productRecord->variants->first();

        return view('pages.studio-preview', [
            'product' => $productRecord,
            'productSlug' => $productRecord->slug,
            'previewType' => $this->previewType($productRecord->slug),
            'colors' => $this->colorPalette($productRecord),
            'safeArea' => $this->safeArea($productRecord->slug),
            'design' => $design,
            'selectedVariant' => $selectedVariant,
        ]);
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'product' => ['required', 'exists:products,slug'],
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'custom_text' => ['nullable', 'string', 'max:500'],
            'text_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'clipart' => ['nullable', 'string', 'max:20'],
            'rotation' => ['nullable', 'integer', 'between:0,359'],
            'scale' => ['nullable', 'numeric', 'between:0.5,2'],
            'uploaded_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:25600'],
        ]);

        $product = Product::where('slug', $validated['product'])->firstOrFail();
        $variant = ProductVariant::whereKey($validated['variant_id'])
            ->where('product_id', $product->id)
            ->firstOrFail();

        $imagePath = null;
        if ($request->hasFile('uploaded_image')) {
            $imagePath = '/storage/' . $request->file('uploaded_image')->store('designs', 'public');
        }

        $design = Design::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'title' => 'Kreasi ' . $product->name,
            'preview_image_url' => $imagePath,
            'custom_text' => $validated['custom_text'] ?? null,
            'text_color' => $validated['text_color'] ?? '#F26B45',
            'side' => 'depan',
            'rotation' => (int) ($validated['rotation'] ?? 0),
            'scale' => (float) ($validated['scale'] ?? 1),
            'metadata' => [
                'product_variant_id' => $variant->id,
                'product_color_name' => $variant->color_name,
                'product_color_hex' => $variant->color_hex,
                'product_size' => $variant->size,
                'clipart' => $validated['clipart'] ?? null,
                'uploaded_image_url' => $imagePath,
            ],
        ]);

        return redirect()->route('studio.preview', [
            'product' => $product->slug,
            'design' => $design->id,
        ]);
    }

    private function previewType(string $slug): string
    {
        return match ($slug) {
            'mug-keramik' => 'mug',
            'tote-bag-canvas' => 'tote',
            'hoodie-jumper' => 'hoodie',
            'casing-armor' => 'phone-case',
            'tumbler-vacuum' => 'tumbler',
            default => 'shirt',
        };
    }

    private function colorPalette(Product $product): array
    {
        $colors = $product->variants
            ->unique('color_name')
            ->map(fn ($variant) => [
                'name' => $variant->color_name,
                'hex' => $variant->color_hex,
            ])
            ->values()
            ->all();

        if ($colors !== []) {
            return $colors;
        }

        return match ($product->slug) {
            'mug-keramik' => [['name' => 'Putih', 'hex' => '#FFFFFF']],
            'tote-bag-canvas' => [['name' => 'Natural', 'hex' => '#D6C7A5']],
            'hoodie-jumper' => [['name' => 'Charcoal', 'hex' => '#374151']],
            'tumbler-vacuum' => [['name' => 'Stainless', 'hex' => '#C8CDD3']],
            'casing-armor' => [['name' => 'Hitam', 'hex' => '#191C1D']],
            default => [['name' => 'Putih', 'hex' => '#FFFFFF']],
        };
    }

    private function sizes(string $slug): array
    {
        if (!in_array($slug, ['kaos-redmango', 'hoodie-jumper'], true)) {
            return [];
        }

        return ['S', 'M', 'L', 'XL', 'XXL'];
    }

    private function safeArea(string $slug): array
    {
        return match ($slug) {
            'mug-keramik' => [
                'classes' => 'absolute left-[25%] right-[25%] top-[31%] bottom-[20%] rounded-lg',
                'label' => 'Area Cetak Muka',
                'detail' => 'Jauh dari gagang, lidah, dan alas mug',
                'side' => 'Muka Mug',
            ],
            'tote-bag-canvas' => [
                'classes' => 'absolute left-[25%] right-[25%] top-[42%] bottom-[15%] rounded-lg',
                'label' => 'Area Cetak Tas',
                'detail' => 'Jauh dari tali, jahitan, dan dasar tas',
                'side' => 'Sisi Depan Tas',
            ],
            'hoodie-jumper' => [
                'classes' => 'absolute left-[31%] right-[31%] top-[38%] bottom-[34%] rounded-lg',
                'label' => 'Area Cetak Torso',
                'detail' => 'Di dada, jauh dari kerah dan saku',
                'side' => 'Sisi Depan',
            ],
            'casing-armor' => [
                'classes' => 'absolute left-[34%] right-[34%] top-[38%] bottom-[32%] rounded-lg',
                'label' => 'Area Cetak Belakang',
                'detail' => 'Jauh dari modul kamera dan sisi casing',
                'side' => 'Panel Belakang',
            ],
            'tumbler-vacuum' => [
                'classes' => 'absolute left-[36%] right-[36%] top-[27%] bottom-[24%] rounded-lg',
                'label' => 'Area Cetak Badan',
                'detail' => 'Jauh dari tutup dan alas tumbler',
                'side' => 'Badan Utama',
            ],
            default => [
                'classes' => 'absolute inset-[20%_25%_18%_25%] rounded-xl',
                'label' => 'Area Cetak A3',
                'detail' => 'Jauh dari kerah, jahitan, dan lengan',
                'side' => 'Sisi Depan',
            ],
        };
    }
}
