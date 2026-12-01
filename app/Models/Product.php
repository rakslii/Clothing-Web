<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'subtitle',
        'description',
        'details',
        'price',
        'compare_at_price',
        'collection_name',
        'is_new_arrival',
        'is_best_seller',
        'is_limited_edition',
        'is_featured',
        'is_active',
        'popularity_score',
        'size_guide',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_limited_edition' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'size_guide' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();

        return $primary ? $primary->url : asset('images/products/placeholder.png');
    }

    public function getSecondaryImageUrlAttribute(): string
    {
        $secondary = $this->images->where('is_primary', false)->first() ?? $this->images->skip(1)->first() ?? $this->images->first();

        return $secondary ? $secondary->url : $this->primary_image_url;
    }

    public function totalStock(): int
    {
        return (int) $this->variants->where('is_active', true)->sum('stock');
    }

    public function availableColors()
    {
        return $this->variants
            ->where('is_active', true)
            ->unique('color_name')
            ->map(fn ($v) => [
                'name' => $v->color_name,
                'hex' => $v->color_hex,
            ])
            ->values();
    }

    public function availableSizes(): array
    {
        $order = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'OS'];

        return $this->variants
            ->where('is_active', true)
            ->pluck('size')
            ->unique()
            ->sortBy(fn ($size) => array_search($size, $order) !== false ? array_search($size, $order) : 99)
            ->values()
            ->all();
    }
}
