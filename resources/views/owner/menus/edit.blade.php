@extends('layouts.owner')

@section('title', 'Edit Menu')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('owner.menu.index') }}"
               class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="font-heading text-xl font-bold text-on-surface">Edit Menu: {{ $menu->name }}</h1>
                <p class="text-xs text-on-surface-variant">Perbarui informasi, harga, atau ketersediaan menu.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('owner.menu.update', $menu) }}" enctype="multipart/form-data"
              class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('owner.menus._form', ['menu' => $menu])

            <div class="mt-6 pt-5 border-t border-surface-container flex items-center justify-end gap-3">
                <a href="{{ route('owner.menu.index') }}"
                   class="px-5 py-2.5 rounded-full bg-surface-container-low text-on-surface-variant text-sm font-semibold hover:bg-surface-container">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-sm font-semibold shadow-md hover:opacity-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

