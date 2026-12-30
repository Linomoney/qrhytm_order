<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_HABIS = 'habis';
    public const PHOTO_DISK = 'public_images';
    public const PHOTO_DIRECTORY = 'menus';
    public const DEFAULT_PHOTO = 'images/rindang.jpg';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'photo',
        'status',
        'is_best_seller',
        'badge',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_best_seller' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function photoRecord(): HasOne
    {
        return $this->hasOne(MenuPhoto::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_TERSEDIA);
    }

    /**
     * Ambil nama file foto yang aman (mencegah path traversal).
     */
    public static function safePhotoFilename(?string $photo): ?string
    {
        if (! is_string($photo) || trim($photo) === '') {
            return null;
        }

        $filename = basename(str_replace('\\', '/', trim($photo)));

        if ($filename === '' || $filename === '.' || $filename === '..') {
            return null;
        }

        if (! preg_match('/^[A-Za-z0-9._-]+$/', $filename)) {
            return null;
        }

        return $filename;
    }

    /**
     * URL foto menu (prioritas dari database agar persisten di Wasmer,
     * lalu cek file di public/images/menus, dengan fallback ke gambar default).
     */
    public function getPhotoUrlAttribute(): string
    {
        if (is_string($this->photo) && str_starts_with($this->photo, 'db:')) {
            return route('menu.photo', [
                'menu' => $this->id,
                'v' => substr(md5($this->photo), 0, 12),
            ]);
        }

        $filename = self::safePhotoFilename($this->photo);

        if ($filename !== null) {
            $relativePath = self::PHOTO_DIRECTORY . '/' . $filename;

            if (Storage::disk(self::PHOTO_DISK)->exists($relativePath)) {
                return asset('images/' . $relativePath);
            }
        }

        return asset(self::DEFAULT_PHOTO);
    }
}

