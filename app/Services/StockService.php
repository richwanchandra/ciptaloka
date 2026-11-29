<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\DeviceModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockService
{
    public const STATUS_IN = 'in';
    public const STATUS_LOW = 'low';
    public const STATUS_OUT = 'out';
    public const STATUS_UNTRACKED = 'untracked';

    /*
    |--------------------------------------------------------------------------
    | Ketersediaan stok
    |--------------------------------------------------------------------------
    */

    public function isTracked(Product $product): bool
    {
        return (bool) $product->track_stock;
    }

    public function productHasVariants(Product $product): bool
    {
        return $product->relationLoaded('variants')
            ? $product->variants->isNotEmpty()
            : $product->variants()->exists();
    }

    /**
     * Ketersediaan stok untuk satu kombinasi produk/varian/perangkat.
     * $device hanya membatasi bila dikirim (casing HP).
     */
    public function availability(Product $product, ?ProductVariant $variant = null, ?DeviceModel $device = null): array
    {
        if (! $this->isTracked($product)) {
            return $this->state(
                tracked: false,
                available: null,
                threshold: 0,
                status: self::STATUS_UNTRACKED,
            );
        }

        $hasVariants = $this->productHasVariants($product);

        if ($hasVariants && $variant === null) {
            return $this->state(true, 0, (int) $product->low_stock_threshold);
        }

        $available = $hasVariants ? (int) $variant->stock : (int) $product->stock;

        if ($device !== null) {
            $available = min($available, (int) $device->stock);
        }

        $threshold = $hasVariants
            ? (int) ($variant->low_stock_threshold ?? 5)
            : (int) $product->low_stock_threshold;

        return $this->state(true, max(0, $available), max(0, $threshold));
    }

    /**
     * Ringkasan stok untuk kartu katalog (agregat semua varian/perangkat).
     */
    public function catalogAvailability(Product $product): array
    {
        if (! $this->isTracked($product)) {
            return $this->state(false, null, 0, self::STATUS_UNTRACKED);
        }

        $product->loadMissing('variants', 'deviceModels');

        $available = $product->variants->isNotEmpty()
            ? (int) $product->variants->sum('stock')
            : (int) $product->stock;

        if ($product->requires_device_model && $product->deviceModels->isNotEmpty()) {
            $available = min($available, (int) $product->deviceModels->where('is_active', true)->sum('stock'));
        }

        $threshold = (int) $product->low_stock_threshold;

        return $this->state(true, max(0, $available), max(0, $threshold));
    }

    public function assertAvailable(
        Product $product,
        ?ProductVariant $variant = null,
        ?DeviceModel $device = null,
        int $quantity = 1,
        ?string $context = null,
    ): void {
        if (! $this->isTracked($product)) {
            return;
        }

        $product->loadMissing('variants');
        $hasVariants = $product->variants->isNotEmpty();

        if ($hasVariants && $variant === null) {
            throw InsufficientStockException::variantUnavailable($product->name);
        }

        if ($hasVariants && $variant !== null && (int) $variant->product_id !== (int) $product->id) {
            throw InsufficientStockException::variantUnavailable($product->name);
        }

        if ($product->requires_device_model && $device === null) {
            throw InsufficientStockException::deviceUnavailable($product->name);
        }

        $state = $this->availability($product, $variant, $device);

        if (($state['available'] ?? 0) < $quantity) {
            $name = $product->name . ($variant ? ' (' . $variant->label . ')' : '');
            if ($device) {
                $name .= ' · ' . $device->label;
            }

            throw InsufficientStockException::forLine($name, $quantity, (int) $state['available']);
        }
    }

    /**
     * Validasi stok untuk seluruh item keranjang.
     *
     * @return array<int, array<string, mixed>> keyed by cart_item id
     */
    public function cartIssues(Cart $cart): array
    {
        $items = $cart->items()
            ->with(['product.variants', 'variant', 'deviceModel'])
            ->get();

        $states = [];

        foreach ($items as $item) {
            $states[$item->id] = $this->cartItemState($item);
        }

        return $states;
    }

    public function cartItemState(CartItem $item): array
    {
        $item->loadMissing(['product.variants', 'variant', 'deviceModel']);

        $product = $item->product;
        $quantity = max(1, (int) $item->quantity);

        if (! $product) {
            return $this->cartState(0, 0, ["Produk untuk item ini sudah tidak tersedia. Hapus item lalu pilih produk lain."]);
        }

        if (! $this->isTracked($product)) {
            return $this->cartState(null, 999, []);
        }

        $snapshot = $item->product_snapshot ?? [];
        $variant = $item->variant ?: $this->resolveVariantFromSnapshot($product, $snapshot);
        $device = $item->deviceModel ?: $this->resolveDeviceFromSnapshot($snapshot);

        $issues = [];

        if ($this->productHasVariants($product) && ! $variant) {
            $issues[] = "Varian produk sudah tidak tersedia. Hapus item ini lalu buat desain ulang.";
        }

        if ($product->requires_device_model && ! $device) {
            $issues[] = "Tipe perangkat HP sudah tidak tersedia. Pilih ulang tipe HP di Studio.";
        }

        $state = $this->availability($product, $variant, $device);
        $available = $state['available'];

        if ($available !== null && $quantity > $available) {
            $issues[] = $available <= 0
                ? 'Stok sudah habis. Hapus item atau pilih varian lain.'
                : "Stok tersisa {$available} pcs. Turunkan jumlah menjadi {$available} atau kurang.";
        }

        return $this->cartState($available, $available ?? 999, $issues, $state);
    }

    private function cartState(?int $available, int $maxQty, array $issues, ?array $state = null): array
    {
        $state ??= $available === null
            ? $this->state(false, null, 0, self::STATUS_UNTRACKED)
            : $this->state(true, $available, 0);

        return [
            'available' => $available,
            'max_qty' => max(0, $maxQty),
            'status' => $state['status'],
            'label' => $state['label'],
            'issues' => $issues,
            'has_issue' => count($issues) > 0,
        ];
    }

    public function resolveVariantFromSnapshot(Product $product, array $snapshot): ?ProductVariant
    {
        $product->loadMissing('variants');

        $color = $snapshot['color_name'] ?? null;
        $size = $snapshot['size'] ?? null;

        if (! $color && ! $size) {
            return null;
        }

        return $product->variants->first(fn (ProductVariant $variant) => $variant->color_name === $color
                && ($size === null || $variant->size === $size))
            ?? $product->variants->first(fn (ProductVariant $variant) => $variant->color_name === $color);
    }

    public function resolveDeviceFromSnapshot(array $snapshot): ?DeviceModel
    {
        $brand = $snapshot['device_brand'] ?? null;
        $model = $snapshot['device_model'] ?? null;

        if (! $brand && ! $model) {
            return null;
        }

        return DeviceModel::query()
            ->where('is_active', true)
            ->when($brand, fn ($query) => $query->where('brand', $brand))
            ->when($model, fn ($query) => $query->where('model_name', $model))
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | Potong & kembalikan stok (atomic + lockForUpdate)
    |--------------------------------------------------------------------------
    */

    /**
     * Potong stok seluruh item pesanan secara atomik.
     * Aman dipanggil berulang: hanya berjalan sekali per pesanan.
     */
    public function deductForOrder(Order $order, ?int $userId = null): bool
    {
        $result = DB::transaction(function () use ($order, $userId) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $lockedOrder) {
                throw new InsufficientStockException('Pesanan tidak ditemukan saat memproses stok.');
            }

            if ($lockedOrder->stock_deducted_at !== null) {
                return ['deducted' => false, 'slugs' => [], 'device_ids' => []];
            }

            $items = $lockedOrder->items()->get();

            $productIds = $items->pluck('product_id')->filter()->unique()->values();
            $variantIds = $items->pluck('product_variant_id')->filter()->unique()->values();
            $deviceIds = $items->pluck('device_model_id')->filter()->unique()->values();

            // Urutan lock selalu sama (products -> variants -> devices) untuk menghindari deadlock.
            $products = Product::whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $variants = ProductVariant::whereIn('id', $variantIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $devices = DeviceModel::whereIn('id', $deviceIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $variantCounts = $productIds->isEmpty()
                ? collect()
                : ProductVariant::whereIn('product_id', $productIds)
                    ->selectRaw('product_id, COUNT(*) as total')
                    ->groupBy('product_id')
                    ->pluck('total', 'product_id');

            $slugs = [];
            $affectedDeviceIds = [];

            foreach ($items as $item) {
                $product = $products->get($item->product_id);

                if (! $product || ! $product->track_stock) {
                    continue;
                }

                $qty = max(1, (int) $item->quantity);
                $hasVariants = (int) ($variantCounts[$product->id] ?? 0) > 0;
                $variant = $item->product_variant_id ? $variants->get($item->product_variant_id) : null;
                $device = $item->device_model_id ? $devices->get($item->device_model_id) : null;

                if ($hasVariants && ! $variant) {
                    throw InsufficientStockException::variantUnavailable($product->name);
                }

                if ($variant && (int) $variant->product_id !== (int) $product->id) {
                    throw InsufficientStockException::variantUnavailable($product->name);
                }

                if ($product->requires_device_model && ! $device) {
                    throw InsufficientStockException::deviceUnavailable($product->name);
                }

                // Validasi semua bucket dulu, baru kurangi. Jika satu gagal, transaksi rollback total.
                $buckets = [];

                if ($hasVariants) {
                    $buckets[] = [
                        'model' => $variant,
                        'kind' => 'variant',
                        'label' => $product->name . ' · ' . $variant->label,
                    ];
                } else {
                    $buckets[] = [
                        'model' => $product,
                        'kind' => 'product',
                        'label' => $product->name,
                    ];
                }

                if ($device) {
                    $buckets[] = [
                        'model' => $device,
                        'kind' => 'device',
                        'label' => 'Casing ' . $device->label,
                    ];
                }

                foreach ($buckets as $bucket) {
                    $available = (int) $bucket['model']->stock;
                    if ($qty > $available) {
                        throw InsufficientStockException::forLine($bucket['label'], $qty, $available);
                    }
                }

                foreach ($buckets as $bucket) {
                    $model = $bucket['model'];
                    $before = (int) $model->stock;
                    $after = $before - $qty;

                    $model->stock = $after;
                    $model->save();

                    $this->recordMovement([
                        'product_id' => $product->id,
                        'product_variant_id' => $bucket['kind'] === 'variant' ? $model->id : null,
                        'device_model_id' => $bucket['kind'] === 'device' ? $model->id : null,
                        'order_id' => $lockedOrder->id,
                        'type' => StockMovement::TYPE_OUT,
                        'quantity' => -$qty,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference_type' => Order::class,
                        'reference_id' => $lockedOrder->id,
                        'notes' => 'Pesanan #' . $lockedOrder->order_number . ' · ' . $bucket['label'],
                        'user_id' => $userId,
                    ]);

                    $slugs[$product->slug] = true;

                    if ($bucket['kind'] === 'device') {
                        $affectedDeviceIds[$model->id] = true;
                    }
                }
            }

            $lockedOrder->update(['stock_deducted_at' => now()]);
            $order->setAttribute('stock_deducted_at', $lockedOrder->stock_deducted_at);

            return [
                'deducted' => true,
                'slugs' => array_keys($slugs),
                'device_ids' => array_keys($affectedDeviceIds),
            ];
        });

        $this->flushCaches($result['slugs'] ?? [], $result['device_ids'] ?? []);

        return (bool) ($result['deducted'] ?? false);
    }

    /**
     * Kembalikan stok pesanan (cancel / reject / expired). Idempoten.
     */
    public function restoreForOrder(Order $order, string $reason = 'Stok dikembalikan', ?int $userId = null): bool
    {
        $result = DB::transaction(function () use ($order, $reason, $userId) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $lockedOrder || $lockedOrder->stock_deducted_at === null || $lockedOrder->stock_restored_at !== null) {
                return ['restored' => false, 'slugs' => [], 'device_ids' => []];
            }

            /*
             * Balikkan tepat bucket yang tercatat saat pemotongan (`out`).
             * Pendekatan ini tetap akurat walau produk diubah menjadi tidak dilacak
             * atau kombinasi varian/perangkat berubah setelah checkout.
             */
            $deductions = StockMovement::where('order_id', $lockedOrder->id)
                ->where('type', StockMovement::TYPE_OUT)
                ->orderBy('id')
                ->get();

            $productIds = $deductions->pluck('product_id')->filter()->unique()->values();
            $variantIds = $deductions->pluck('product_variant_id')->filter()->unique()->values();
            $deviceIds = $deductions->pluck('device_model_id')->filter()->unique()->values();

            $products = Product::whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $variants = ProductVariant::whereIn('id', $variantIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $devices = DeviceModel::withTrashed()->whereIn('id', $deviceIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $slugs = [];
            $affectedDeviceIds = [];

            foreach ($deductions as $deduction) {
                $qty = abs((int) $deduction->quantity);

                if ($qty < 1) {
                    continue;
                }

                $model = null;
                $kind = 'product';

                if ($deduction->device_model_id) {
                    $model = $devices->get($deduction->device_model_id);
                    $kind = 'device';
                } elseif ($deduction->product_variant_id) {
                    $model = $variants->get($deduction->product_variant_id);
                    $kind = 'variant';
                } elseif ($deduction->product_id) {
                    $model = $products->get($deduction->product_id);
                }

                if (! $model) {
                    // Entity sudah dihapus permanen; tidak ada bucket stok yang bisa dikembalikan.
                    continue;
                }

                $before = (int) $model->stock;
                $after = $before + $qty;

                $model->stock = $after;
                $model->save();

                $this->recordMovement([
                    'product_id' => $deduction->product_id,
                    'product_variant_id' => $kind === 'variant' ? $model->id : null,
                    'device_model_id' => $kind === 'device' ? $model->id : null,
                    'order_id' => $lockedOrder->id,
                    'type' => StockMovement::TYPE_RETURN,
                    'quantity' => $qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference_type' => Order::class,
                    'reference_id' => $lockedOrder->id,
                    'notes' => 'Pengembalian stok pesanan #' . $lockedOrder->order_number . ' · ' . $reason,
                    'user_id' => $userId,
                ]);

                if ($deduction->product_id && ($product = $products->get($deduction->product_id))) {
                    $slugs[$product->slug] = true;
                }

                if ($kind === 'device') {
                    $affectedDeviceIds[$model->id] = true;
                }
            }

            $lockedOrder->update(['stock_restored_at' => now()]);
            $order->setAttribute('stock_restored_at', $lockedOrder->stock_restored_at);

            return [
                'restored' => true,
                'slugs' => array_keys($slugs),
                'device_ids' => array_keys($affectedDeviceIds),
            ];
        });

        $this->flushCaches($result['slugs'] ?? [], $result['device_ids'] ?? []);

        return (bool) ($result['restored'] ?? false);
    }

    /*
    |--------------------------------------------------------------------------
    | Penyesuaian manual admin
    |--------------------------------------------------------------------------
    */

    /**
     * @param  string  $mode  set | increment | decrement
     */
    public function adjustStock(
        ?Product $product,
        string $targetType,
        ?int $targetId,
        string $mode,
        int $quantity,
        ?string $notes = null,
        ?int $userId = null,
        ?string $type = null,
        string $referenceType = 'admin_adjustment',
    ): ?StockMovement {
        $targetType = in_array($targetType, ['product', 'variant', 'device'], true) ? $targetType : 'product';
        $mode = in_array($mode, ['set', 'increment', 'decrement'], true) ? $mode : 'increment';
        $quantity = max(0, $quantity);

        $result = DB::transaction(function () use ($product, $targetType, $targetId, $mode, $quantity, $notes, $userId, $type, $referenceType) {
            $model = null;

            if ($targetType === 'product') {
                if (! $product) {
                    throw new InsufficientStockException('Produk target stok tidak ditemukan.');
                }

                $model = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            } elseif ($targetType === 'variant') {
                if (! $product) {
                    throw new InsufficientStockException('Produk target varian tidak ditemukan.');
                }

                $model = ProductVariant::whereKey($targetId)
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            } else {
                $model = DeviceModel::withTrashed()->whereKey($targetId)->lockForUpdate()->firstOrFail();
            }

            $before = (int) $model->stock;
            $delta = match ($mode) {
                'set' => $quantity - $before,
                'decrement' => -$quantity,
                default => $quantity,
            };
            $after = $before + $delta;

            if ($after < 0) {
                throw InsufficientStockException::forLine(
                    $targetType === 'variant' ? ($product?->name . ' · ' . $model->label) : ($product?->name ?? 'Tipe perangkat'),
                    abs($delta),
                    $before,
                );
            }

            if ($delta === 0) {
                return ['movement' => null, 'slugs' => [], 'device_ids' => []];
            }

            $model->stock = $after;
            $model->save();

            $movement = $this->recordMovement([
                'product_id' => $product?->id,
                'product_variant_id' => $targetType === 'variant' ? $model->id : null,
                'device_model_id' => $targetType === 'device' ? $model->id : null,
                'type' => $type ?: ($mode === 'set'
                    ? StockMovement::TYPE_ADJUSTMENT
                    : ($delta > 0 ? StockMovement::TYPE_IN : StockMovement::TYPE_OUT)),
                'quantity' => $delta,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => $referenceType,
                'reference_id' => null,
                'notes' => $notes ?: 'Penyesuaian stok manual oleh admin.',
                'user_id' => $userId,
            ]);

            return [
                'movement' => $movement,
                'slugs' => $product ? [$product->slug] : [],
                'device_ids' => $targetType === 'device' ? [$model->id] : [],
            ];
        });

        $this->flushCaches($result['slugs'] ?? [], $result['device_ids'] ?? []);

        return $result['movement'] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Data monitoring admin
    |--------------------------------------------------------------------------
    */

    /**
     * Semua baris stok yang dilacak: produk tanpa varian, varian, dan tipe perangkat.
     */
    public function inventoryRows(?string $search = null, ?string $type = null, ?string $status = null, ?int $productId = null): Collection
    {
        $rows = collect();

        $products = Product::with(['variants'])
            ->when($productId, fn ($query) => $query->whereKey($productId))
            ->orderBy('name')
            ->get();

        foreach ($products as $product) {
            $tracked = (bool) $product->track_stock;

            if ($product->variants->isEmpty()) {
                $rows->push($this->row([
                    'target_type' => 'product',
                    'target_id' => $product->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'label' => $product->name,
                    'sku' => null,
                    'stock' => (int) $product->stock,
                    'threshold' => (int) $product->low_stock_threshold,
                    'tracked' => $tracked,
                    'updated_at' => $product->updated_at,
                ]));
                continue;
            }

            foreach ($product->variants as $variant) {
                $rows->push($this->row([
                    'target_type' => 'variant',
                    'target_id' => $variant->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'label' => $variant->label,
                    'sku' => $variant->sku,
                    'stock' => (int) $variant->stock,
                    'threshold' => (int) $variant->low_stock_threshold,
                    'tracked' => $tracked,
                    'updated_at' => $variant->updated_at,
                ]));
            }
        }

        $devices = DeviceModel::with('products')
            ->when($productId, fn ($query) => $query->whereHas('products', fn ($q) => $q->whereKey($productId)))
            ->orderBy('brand')
            ->orderBy('model_name')
            ->get();

        foreach ($devices as $device) {
            $rows->push($this->row([
                'target_type' => 'device',
                'target_id' => $device->id,
                'product_id' => $device->products->first()?->id,
                'product_name' => $device->products->pluck('name')->join(', ') ?: 'Casing HP',
                'product_slug' => $device->products->first()?->slug,
                'label' => $device->label,
                'sku' => $device->slug,
                'stock' => (int) $device->stock,
                'threshold' => (int) $device->low_stock_threshold,
                'tracked' => true,
                'updated_at' => $device->updated_at,
            ]));
        }

        if ($search) {
            $needle = mb_strtolower($search);
            $rows = $rows->filter(fn (array $row) => str_contains(mb_strtolower($row['product_name']), $needle)
                || str_contains(mb_strtolower($row['label']), $needle)
                || str_contains(mb_strtolower((string) $row['sku']), $needle));
        }

        if ($type && in_array($type, ['product', 'variant', 'device'], true)) {
            $rows = $rows->where('target_type', $type);
        }

        if ($status && in_array($status, [self::STATUS_IN, self::STATUS_LOW, self::STATUS_OUT, self::STATUS_UNTRACKED], true)) {
            $rows = $rows->where('status', $status);
        }

        $priority = [self::STATUS_OUT => 0, self::STATUS_LOW => 1, self::STATUS_UNTRACKED => 2, self::STATUS_IN => 3];

        return $rows
            ->sort(function (array $a, array $b) use ($priority) {
                return [$priority[$a['status']] ?? 9, $a['stock'], $a['label']]
                    <=> [$priority[$b['status']] ?? 9, $b['stock'], $b['label']];
            })
            ->values();
    }

    public function summary(): array
    {
        $rows = $this->inventoryRows();

        return [
            'total' => $rows->count(),
            'out' => $rows->where('status', self::STATUS_OUT)->count(),
            'low' => $rows->where('status', self::STATUS_LOW)->count(),
            'in' => $rows->where('status', self::STATUS_IN)->count(),
            'untracked' => $rows->where('status', self::STATUS_UNTRACKED)->count(),
            'total_units' => (int) $rows->where('tracked', true)->sum('stock'),
        ];
    }

    public function lowStockItems(int $limit = 5): Collection
    {
        return $this->inventoryRows()
            ->filter(fn (array $row) => in_array($row['status'], [self::STATUS_OUT, self::STATUS_LOW], true))
            ->take($limit)
            ->values();
    }

    public function targetsForProduct(Product $product): array
    {
        $product->loadMissing('variants');

        $targets = [];

        if ($product->variants->isEmpty()) {
            $state = $this->availability($product);

            $targets[] = [
                'key' => 'product-' . $product->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'target_type' => 'product',
                'target_id' => $product->id,
                'label' => $product->name,
                'sku' => null,
                'stock' => (int) $product->stock,
                'threshold' => (int) $product->low_stock_threshold,
                'status' => $state['status'],
                'status_label' => $state['label'],
            ];

            return $targets;
        }

        foreach ($product->variants as $variant) {
            $state = $this->availability($product, $variant);

            $targets[] = [
                'key' => 'variant-' . $variant->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'target_type' => 'variant',
                'target_id' => $variant->id,
                'label' => $variant->label,
                'sku' => $variant->sku,
                'stock' => (int) $variant->stock,
                'threshold' => (int) $variant->low_stock_threshold,
                'status' => $state['status'],
                'status_label' => $state['label'],
            ];
        }

        return $targets;
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function row(array $data): array
    {
        $tracked = (bool) $data['tracked'];
        $stock = max(0, (int) $data['stock']);
        $threshold = max(0, (int) $data['threshold']);

        if (! $tracked) {
            $status = self::STATUS_UNTRACKED;
            $statusLabel = 'Tidak Dilacak';
        } elseif ($stock <= 0) {
            $status = self::STATUS_OUT;
            $statusLabel = 'Habis';
        } elseif ($stock <= $threshold) {
            $status = self::STATUS_LOW;
            $statusLabel = 'Menipis';
        } else {
            $status = self::STATUS_IN;
            $statusLabel = 'Aman';
        }

        $data['stock'] = $stock;
        $data['threshold'] = $threshold;
        $data['tracked'] = $tracked;
        $data['status'] = $status;
        $data['status_label'] = $statusLabel;
        $data['key'] = $data['target_type'] . '-' . $data['target_id'];

        return $data;
    }

    private function state(bool $tracked, ?int $available, int $threshold, ?string $status = null): array
    {
        $status ??= ! $tracked
            ? self::STATUS_UNTRACKED
            : ($available <= 0
                ? self::STATUS_OUT
                : ($available <= $threshold ? self::STATUS_LOW : self::STATUS_IN));

        $label = match ($status) {
            self::STATUS_UNTRACKED => 'Stok Tersedia',
            self::STATUS_OUT => 'Stok Habis',
            self::STATUS_LOW => 'Tersisa ' . (int) $available . ' pcs',
            default => 'Stok Tersedia',
        };

        return [
            'tracked' => $tracked,
            'available' => $available,
            'threshold' => $threshold,
            'status' => $status,
            'in_stock' => $tracked ? (int) $available > 0 : true,
            'low_stock' => $tracked && (int) $available > 0 && (int) $available <= $threshold,
            'label' => $label,
        ];
    }

    private function recordMovement(array $attributes): StockMovement
    {
        return StockMovement::create($attributes);
    }

    private function flushCaches(array $slugs, array $deviceIds): void
    {
        foreach (array_unique($slugs) as $slug) {
            Cache::forget(StudioConfigService::productCacheKey($slug));
        }

        if ($deviceIds !== []) {
            $deviceSlugs = DeviceModel::withTrashed()
                ->whereIn('id', $deviceIds)
                ->with('products')
                ->get()
                ->flatMap(fn (DeviceModel $device) => $device->products->pluck('slug'))
                ->unique();

            foreach ($deviceSlugs as $slug) {
                Cache::forget(StudioConfigService::productCacheKey($slug));
            }
        }
    }
}
