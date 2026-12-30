@if ($errors->any())
    <div class="mb-5 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-on-surface mb-1.5">Nama Menu <span class="text-error">*</span></label>
        <input id="name" name="name" type="text" required
               value="{{ old('name', $menu->name ?? '') }}"
               placeholder="Contoh: Aren Latte"
               class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
    </div>

    <div>
        <label for="category_id" class="block text-sm font-semibold text-on-surface mb-1.5">Kategori <span class="text-error">*</span></label>
        <select id="category_id" name="category_id" required
                class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $menu->category_id ?? 0) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="price" class="block text-sm font-semibold text-on-surface mb-1.5">Harga (Rupiah)</label>
        <input id="price" name="price" type="number" min="0" step="500"
               value="{{ old('price', $menu->price ?? '') }}"
               placeholder="Contoh: 18000"
               class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-on-surface mb-1.5">Status Ketersediaan <span class="text-error">*</span></label>
        <select id="status" name="status" required
                class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
            <option value="tersedia" @selected(old('status', $menu->status ?? 'tersedia') === 'tersedia')>Tersedia</option>
            <option value="habis" @selected(old('status', $menu->status ?? 'tersedia') === 'habis')>Habis</option>
        </select>
    </div>

    <div>
        <label for="badge" class="block text-sm font-semibold text-on-surface mb-1.5">Label / Badge (Opsional)</label>
        <input id="badge" name="badge" type="text"
               value="{{ old('badge', $menu->badge ?? '') }}"
               placeholder="Contoh: Favorit / Best Seller / Baru"
               class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
    </div>

    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none px-4 py-2.5 rounded-xl bg-surface-container-low w-full">
            <input type="checkbox" name="is_best_seller" value="1"
                   @checked(old('is_best_seller', $menu->is_best_seller ?? false))
                   class="w-4 h-4 rounded accent-primary-container">
            <span class="text-sm font-medium text-on-surface">Tampilkan di Menu Populer / Best Seller</span>
        </label>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-on-surface mb-1.5">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Deskripsi rasa, komposisi, atau ukuran porsi..."
                  class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">{{ old('description', $menu->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="photo" class="block text-sm font-semibold text-on-surface mb-1.5">Foto Menu (JPG/PNG/WebP, maks 2 MB)</label>
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
               class="block w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary-fixed file:text-on-primary-fixed hover:file:bg-primary-fixed/80">

        @if (!empty($menu?->photo))
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ $menu->photo_url }}" alt="{{ $menu->name }}" class="w-20 h-20 rounded-xl object-cover shadow-sm">
                <label class="inline-flex items-center gap-2 text-xs text-error font-medium cursor-pointer">
                    <input type="checkbox" name="remove_photo" value="1" class="rounded accent-error">
                    <span>Hapus foto saat ini</span>
                </label>
            </div>
        @endif
    </div>
</div>

