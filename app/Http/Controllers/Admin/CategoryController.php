<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola kategori.');
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola kategori.');
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $category = Category::create($data);
        ActivityLog::log('created', 'Category', $category->id, [], $data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function edit(Category $category)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola kategori.');
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin mengelola kategori.');
        $old  = $category->toArray();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if (array_key_exists('image_url', $data) && $data['image_url'] !== $category->image_url) {
            $data['image_base64'] = null;
        }

        $category->update($data);
        ActivityLog::log('updated', 'Category', $category->id, $old, $data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        abort_if(auth()->user()->role === 'staff', 403, 'Staff tidak memiliki izin menghapus kategori.');
        $name = $category->name;
        ActivityLog::log('deleted', 'Category', $category->id, $category->toArray(), []);
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
