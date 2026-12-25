<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'qrhytm_cart';

    /**
     * Ambil seluruh item keranjang dengan data menu terbaru dari database.
     *
     * @return Collection<int, array{key: string, menu: Menu, qty: int, notes: ?string, subtotal: int}>
     */
    public function items(): Collection
    {
        $raw = session(self::SESSION_KEY, []);
        if (empty($raw)) {
            return collect();
        }

        $menuIds = collect($raw)->pluck('menu_id')->unique()->values();
        $menus = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $items = collect();
        foreach ($raw as $key => $entry) {
            $menu = $menus->get($entry['menu_id']);
            if (! $menu || $menu->price === null || $menu->status !== Menu::STATUS_TERSEDIA) {
                continue;
            }

            $qty = max(1, (int) $entry['qty']);
            $items->push([
                'key' => $key,
                'menu' => $menu,
                'qty' => $qty,
                'notes' => $entry['notes'] ?? null,
                'subtotal' => $menu->price * $qty,
            ]);
        }

        return $items;
    }

    /**
     * Tambah item ke keranjang (item dengan catatan berbeda dipisah).
     */
    public function add(Menu $menu, int $qty = 1, ?string $notes = null): void
    {
        $cleanNotes = $notes ? trim($notes) : null;
        $key = $this->makeKey($menu->id, $cleanNotes);

        $cart = session(self::SESSION_KEY, []);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += max(1, $qty);
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'qty' => max(1, $qty),
                'notes' => $cleanNotes,
            ];
        }

        session([self::SESSION_KEY => $cart]);
    }

    /**
     * Perbarui jumlah item di keranjang; hapus jika qty <= 0.
     */
    public function updateQty(string $key, int $qty): void
    {
        $cart = session(self::SESSION_KEY, []);

        if (! isset($cart[$key])) {
            return;
        }

        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = min(99, $qty);
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(string $key): void
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$key]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function totalQty(): int
    {
        return $this->items()->sum('qty');
    }

    public function subtotal(): int
    {
        return $this->items()->sum('subtotal');
    }

    public function serviceFee(): int
    {
        return 0; // Biaya layanan gratis sesuai prototype Warkop Rindang Teduh
    }

    public function total(): int
    {
        return $this->subtotal() + $this->serviceFee();
    }

    private function makeKey(int $menuId, ?string $notes): string
    {
        return $menuId . '_' . md5((string) $notes);
    }
}

