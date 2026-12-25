@extends('layouts.owner')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tambah Kategori -->
        <div class="lg:col-span-1">
            <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm sticky top-24">
                <h2 class="font-heading text-lg font-bold text-on-surface">Tambah Kategori</h2>
                <p class="text-xs text-on-surface-variant mt-1 mb-4">Kelompokkan menu agar pelanggan mudah mencari.</p>

                @if ($errors->any())
                    <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-error-container text-on-error-container text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.category.store') }}" class="flex flex-col gap-3.5">
                    @csrf
                    <div>
                        <label for="cat-name" class="block text-xs font-semibold text-on-surface mb-1">Nama Kategori <span class="text-error">*</span></label>
                        <input id="cat-name" name="name" type="text" required value="{{ old('name') }}"
                               placeholder="Contoh: Cold Brew"
                               class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
                    </div>

                    <div>
                        <label for="cat-order" class="block text-xs font-semibold text-on-surface mb-1">Urutan Tampil</label>
                        <input id="cat-order" name="sort_order" type="number" min="0" value="{{ old('sort_order') }}"
                               placeholder="Otomatis di akhir"
                               class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
                    </div>

                    <button type="submit"
                            class="mt-1 w-full py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-sm font-semibold shadow-md hover:opacity-95">
                        + Tambah Kategori
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Kategori -->
        <div class="lg:col-span-2">
            <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="font-heading text-lg font-bold text-on-surface">Daftar Kategori Menu</h1>
                        <p class="text-xs text-on-surface-variant">Total {{ $categories->count() }} kategori terdaftar</p>
                    </div>
                </div>

                <div class="divide-y divide-surface-container">
                    @foreach ($categories as $category)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <form method="POST" action="{{ route('owner.category.update', $category) }}"
                                  class="flex-1 flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0"
                                       title="Urutan"
                                       class="w-16 px-2.5 py-1.5 rounded-lg bg-surface-container-low text-xs font-semibold text-center text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                                <input type="text" name="name" value="{{ $category->name }}" required
                                       class="flex-1 min-w-[160px] px-3 py-1.5 rounded-lg bg-surface-container-low text-sm font-medium text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                                <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-semibold">
                                    {{ $category->menus_count }} menu
                                </span>
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-full bg-primary-fixed text-on-primary-fixed text-xs font-semibold hover:opacity-90">
                                    Simpan
                                </button>
                            </form>

                            <form method="POST" action="{{ route('owner.category.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-error-container text-on-surface-variant hover:text-on-error-container text-xs font-semibold transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

