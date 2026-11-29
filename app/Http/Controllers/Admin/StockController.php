<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->string('search')->trim()->toString() ?: null,
            'type' => $request->string('type')->toString() ?: null,
            'status' => $request->string('status')->toString() ?: null,
            'product_id' => $request->integer('product_id') ?: null,
        ];

        $rows = $this->stockService->inventoryRows(
            $filters['search'],
            $filters['type'],
            $filters['status'],
            $filters['product_id'],
        );

        $perPage = 25;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            [
                'path' => route('admin.stock.index'),
                'query' => $request->query(),
            ],
        );

        return view('admin.stock.index', [
            'rows' => $paginator,
            'summary' => $this->stockService->summary(),
            'products' => Product::orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'variant', 'deviceModel', 'order', 'user'])->latest('id');

        if ($type = $request->input('type')) {
            if (in_array($type, ['in', 'out', 'adjustment', 'return'], true)) {
                $query->where('type', $type);
            }
        }

        if ($productId = $request->integer('product_id')) {
            $query->where('product_id', $productId);
        }

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($order) => $order->where('order_number', 'like', "%{$search}%"))
                    ->orWhereHas('product', fn ($product) => $product->where('name', 'like', "%{$search}%"));
            });
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return view('admin.stock.movements', [
            'movements' => $query->paginate(30)->withQueryString(),
            'summary' => $this->stockService->summary(),
            'products' => Product::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function adjust(Request $request)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengubah stok.');

        $data = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'target_type' => 'required|in:product,variant,device',
            'target_id' => 'nullable|integer',
            'mode' => 'required|in:set,increment,decrement',
            'quantity' => 'required|integer|min:0|max:1000000',
            'notes' => 'nullable|string|max:500',
            'type' => 'nullable|in:in,out,adjustment,return',
        ]);

        if ($data['mode'] === 'decrement' && (int) $data['quantity'] < 1) {
            throw ValidationException::withMessages(['quantity' => 'Jumlah pengurangan stok minimal 1.']);
        }

        $product = ! empty($data['product_id']) ? Product::find($data['product_id']) : null;

        if ($data['target_type'] !== 'device' && ! $product) {
            throw ValidationException::withMessages(['product_id' => 'Produk wajib dipilih untuk target stok ini.']);
        }

        if ($data['target_type'] !== 'product' && empty($data['target_id'])) {
            throw ValidationException::withMessages(['target_id' => 'Target stok tidak valid.']);
        }

        $targetId = $data['target_type'] === 'product'
            ? (int) ($product?->id ?? $data['target_id'])
            : (int) $data['target_id'];

        try {
            $movement = $this->stockService->adjustStock(
                $product,
                $data['target_type'],
                $targetId,
                $data['mode'],
                (int) $data['quantity'],
                $data['notes'] ?? null,
                auth()->id(),
                $data['type'] ?? null,
                'admin_adjustment',
            );
        } catch (InsufficientStockException $e) {
            return $this->redirectBack($request)
                ->with('error', $e->getMessage())
                ->withErrors(['quantity' => $e->getMessage()]);
        }

        ActivityLog::log('stock_adjusted', 'StockMovement', $movement?->id, [], [
            'product_id' => $product?->id,
            'target_type' => $data['target_type'],
            'target_id' => $targetId,
            'mode' => $data['mode'],
            'quantity' => (int) $data['quantity'],
            'delta' => $movement?->quantity,
            'stock_after' => $movement?->stock_after,
        ]);

        $message = $movement
            ? "Stok berhasil diperbarui menjadi {$movement->stock_after} pcs ({$movement->type_label})."
            : 'Tidak ada perubahan stok (jumlah sama dengan stok saat ini).';

        return $this->redirectBack($request)->with('success', $message);
    }

    private function redirectBack(Request $request)
    {
        $redirect = back();

        $anchor = preg_replace('/[^a-z0-9\-_]/i', '', (string) $request->input('anchor', ''));

        if ($anchor !== '') {
            $redirect->withFragment($anchor);
        }

        return $redirect;
    }
}
