<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreCategoryRequest;
use App\Http\Requests\Owner\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori beserta jumlah menu di tiap kategori.
     */
    public function index(): View
    {
        $categories = Category::withCount('menus')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('owner.categories.index', compact('categories'));
    }

    /**
     * Simpan kategori baru.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? (Category::max('sort_order') + 1);

        Category::create($data);

        return redirect()
            ->route('owner.category.index')
            ->with('success', 'Kategori "' . $data['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui kategori.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? $category->sort_order;

        $category->update($data);

        return redirect()
            ->route('owner.category.index')
            ->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus kategori jika belum memiliki menu terkait.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->menus()->exists()) {
            return back()->with('error', 'Kategori "' . $category->name . '" masih memiliki menu. Pindahkan atau hapus menunya terlebih dahulu.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('owner.category.index')
            ->with('success', 'Kategori "' . $name . '" berhasil dihapus.');
    }
}

