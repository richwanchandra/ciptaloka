<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StudioAsset;
use App\Models\StudioAssetCategory;
use App\Services\StudioConfigService;
use App\Services\StudioDesignStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudioAssetController extends Controller
{
    public function __construct(
        private StudioConfigService $configService,
        private StudioDesignStorageService $storageService
    ) {}

    public function index(Request $request)
    {
        $categories = StudioAssetCategory::withCount('assets')->orderBy('sort_order')->get();
        $query = StudioAsset::with('category');

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($catId = $request->input('category_id')) {
            $query->where('studio_asset_category_id', $catId);
        }
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $assets = $query->latest()->paginate(20)->withQueryString();

        return view('admin.studio-assets.index', compact('assets', 'categories'));
    }

    public function storeCategory(Request $request)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:studio_asset_categories,name',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $cat = StudioAssetCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        ActivityLog::log('created', 'StudioAssetCategory', $cat->id, [], $cat->toArray());
        $this->configService->flushAssets();

        return back()->with('success', "Kategori aset \"{$cat->name}\" ditambahkan.");
    }

    public function destroyCategory(StudioAssetCategory $category)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $name = $category->name;
        ActivityLog::log('deleted', 'StudioAssetCategory', $category->id, $category->toArray(), []);
        $category->delete();
        $this->configService->flushAssets();

        return back()->with('success', "Kategori aset \"{$name}\" dihapus.");
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'studio_asset_category_id' => 'required|exists:studio_asset_categories,id',
            'title' => 'required|string|max:120',
            'type' => 'required|in:clipart,template,font',
            'asset_file' => 'required|file|mimes:png,svg,webp,jpg,jpeg|max:5120',
        ]);

        $stored = $this->storageService->storeAdminStudioAsset($request->file('asset_file'));

        $asset = StudioAsset::create([
            'studio_asset_category_id' => $data['studio_asset_category_id'],
            'title' => $data['title'],
            'type' => $data['type'],
            'file_path' => $stored['path'],
            'mime_type' => $stored['mime'],
            'is_active' => true,
        ]);

        ActivityLog::log('created', 'StudioAsset', $asset->id, [], $asset->toArray());
        $this->configService->flushAssets();

        return back()->with('success', "Aset studio \"{$asset->title}\" berhasil diunggah & aktif di Studio.");
    }

    public function update(Request $request, StudioAsset $studioAsset)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $data = $request->validate([
            'studio_asset_category_id' => 'required|exists:studio_asset_categories,id',
            'title' => 'required|string|max:120',
            'type' => 'required|in:clipart,template,font',
            'is_active' => 'boolean',
        ]);

        $old = $studioAsset->toArray();
        $studioAsset->update([
            'studio_asset_category_id' => $data['studio_asset_category_id'],
            'title' => $data['title'],
            'type' => $data['type'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::log('updated', 'StudioAsset', $studioAsset->id, $old, $studioAsset->toArray());
        $this->configService->flushAssets();

        return back()->with('success', "Aset \"{$studioAsset->title}\" diperbarui.");
    }

    public function toggle(StudioAsset $studioAsset)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $studioAsset->update(['is_active' => ! $studioAsset->is_active]);
        $this->configService->flushAssets();

        return back()->with('success', 'Status aset studio diperbarui secara real-time.');
    }

    public function destroy(StudioAsset $studioAsset)
    {
        abort_if(auth()->user()->role === 'staff', 403);
        $title = $studioAsset->title;
        ActivityLog::log('deleted', 'StudioAsset', $studioAsset->id, $studioAsset->toArray(), []);
        // Soft-delete sehingga riwayat snapshot tetap aman; file fisik tidak dihapus jika masih dibutuhkan
        $studioAsset->delete();
        $this->configService->flushAssets();

        return back()->with('success', "Aset \"{$title}\" dinonaktifkan & dihapus dari Studio.");
    }
}
