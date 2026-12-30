<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreMenuRequest;
use App\Http\Requests\Owner\UpdateMenuRequest;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuPhoto;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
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
        $uploadedPhoto = $request->file('photo');
        unset($data['photo']);

        $menu = Menu::create($data);

        if ($uploadedPhoto) {
            $menu->update([
                'photo' => $this->storePhoto($menu, $uploadedPhoto),
            ]);
        }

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
        $uploadedPhoto = $request->file('photo');
        unset($data['remove_photo'], $data['photo']);

        if ($request->boolean('remove_photo') && $menu->photo) {
            $this->deletePhoto($menu);
            $data['photo'] = null;
        }

        if ($uploadedPhoto) {
            $this->deletePhoto($menu);
            $data['photo'] = $this->storePhoto($menu, $uploadedPhoto);
        }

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

        $this->deletePhoto($menu);

        $menu->delete();

        return redirect()
            ->route('owner.menu.index')
            ->with('success', 'Menu "' . $name . '" berhasil dihapus.');
    }

    /**
     * Simpan foto menu ke database (persisten lintas redeploy) dengan penanda versi unik.
     */
    private function storePhoto(Menu $menu, UploadedFile $file): string
    {
        $this->ensureMenuPhotosTable();

        $raw = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');

        MenuPhoto::updateOrCreate(
            ['menu_id' => $menu->id],
            [
                'mime_type' => $mime,
                'data' => base64_encode($raw !== false ? $raw : ''),
            ]
        );

        return 'db:' . Str::uuid()->toString() . '.' . $extension;
    }

    /**
     * Hapus foto menu dari database maupun file lokal lama (tanpa path traversal).
     */
    private function deletePhoto(Menu $menu): void
    {
        if (Schema::hasTable('menu_photos')) {
            MenuPhoto::where('menu_id', $menu->id)->delete();
        }

        if (is_string($menu->photo) && ! str_starts_with($menu->photo, 'db:')) {
            $filename = Menu::safePhotoFilename($menu->photo);

            if ($filename !== null) {
                Storage::disk(Menu::PHOTO_DISK)->delete(Menu::PHOTO_DIRECTORY . '/' . $filename);
            }
        }
    }

    /**
     * Pastikan tabel menu_photos tersedia meskipun deploy tidak menjalankan migrate manual.
     */
    private function ensureMenuPhotosTable(): void
    {
        if (Schema::hasTable('menu_photos')) {
            return;
        }

        Schema::create('menu_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->unique()->constrained('menu')->cascadeOnDelete();
            $table->string('mime_type', 50);
            $table->longText('data');
            $table->timestamps();
        });
    }
}

