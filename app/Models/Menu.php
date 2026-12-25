<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_HABIS = 'habis';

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

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_TERSEDIA);
    }
}

