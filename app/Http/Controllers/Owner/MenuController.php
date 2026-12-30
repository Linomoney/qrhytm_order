<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreMenuRequest;
use App\Http\Requests\Owner\UpdateMenuRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Tampilkan daftar menu beserta ringkasan status & filter kategori/pencarian.
     */
    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        $menusQuery = Menu::with('category')
            ->when($request->filled('category_id'), function ($q) use ($request) {
                $q->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = '%' . trim($request->string('search')) . '%';
                $q->where('name', 'like', $search);
            })
            ->orderBy('category_id')
            ->orderBy('name');

        $menus = $menusQuery->paginate(15)->withQueryString();

        $totalMenus = Menu::count();
        $availableMenus = Menu::where('status', Menu::STATUS_TERSEDIA)->count();

        return view('owner.menus.index', compact(
            'menus',
            'categories',
            'totalMenus',
            'availableMenus'
        ));
    }

    /**
     * Tampilkan form tambah menu baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('owner.menus.create', compact('categories'));
    }

    /**
     * Simpan menu baru ke database.
     */
    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_best_seller'] = $request->boolean('is_best_seller');

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->storePhoto($request->file('photo'));
        }

        Menu::create($data);

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu "' . $data['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit menu.
     */
    public function edit(Menu $menu): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('owner.menus.edit', compact('menu', 'categories'));
    }

    /**
     * Perbarui data menu.
     */
    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();
        $data['is_best_seller'] = $request->boolean('is_best_seller');

        if ($request->boolean('remove_photo') && $menu->photo) {
            $this->deletePhoto($menu->photo);
            $data['photo'] = null;
        }

        if ($request->hasFile('photo')) {
            $this->deletePhoto($menu->photo);
            $data['photo'] = $this->storePhoto($request->file('photo'));
        }

        unset($data['remove_photo']);
        $menu->update($data);

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui.');
    }

    /**
     * Toggle cepat status menu antara tersedia dan habis.
     */
    public function toggleStatus(Request $request, Menu $menu): RedirectResponse|JsonResponse
    {
        $newStatus = $menu->status === Menu::STATUS_TERSEDIA
            ? Menu::STATUS_HABIS
            : Menu::STATUS_TERSEDIA;

        $menu->update(['status' => $newStatus]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $newStatus,
                'message' => 'Status menu "' . $menu->name . '" diubah menjadi ' . $newStatus . '.',
            ]);
        }

        return back()->with('success', 'Status menu "' . $menu->name . '" diubah menjadi ' . ucfirst($newStatus) . '.');
    }

    /**
     * Hapus menu beserta foto (jika ada).
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        $name = $menu->name;

        $this->deletePhoto($menu->photo);

        $menu->delete();

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu "' . $name . '" berhasil dihapus.');
    }

    /**
     * Simpan file foto menu ke public/images/menus dengan nama file unik dan aman.
     */
    private function storePhoto(UploadedFile $file): string
    {
        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;

        return Storage::disk(Menu::PHOTO_DISK)->putFileAs(Menu::PHOTO_DIRECTORY, $file, $filename);
    }

    /**
     * Hapus file foto menu lama secara aman tanpa path traversal.
     */
    private function deletePhoto(?string $photo): void
    {
        $filename = Menu::safePhotoFilename($photo);

        if ($filename === null) {
            return;
        }

        Storage::disk(Menu::PHOTO_DISK)->delete(Menu::PHOTO_DIRECTORY . '/' . $filename);
    }
}

