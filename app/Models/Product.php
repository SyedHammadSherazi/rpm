<?php

namespace App\Models;

use App\Models\Concerns\HasUrduContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory, HasUrduContent;

    /** Stock at or below this number is flagged as low stock. */
    public const LOW_STOCK_THRESHOLD = 5;

    protected $fillable = [
        'category_id',
        'brand_id',
        'sku',
        'name',
        'name_ur',
        'description',
        'description_ur',
        'price',
        'sale_price',
        'stock_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function bikeModels(): BelongsToMany
    {
        return $this->belongsToMany(BikeModel::class, 'bike_model_product');
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= self::LOW_STOCK_THRESHOLD;
    }

    /** Price a customer pays right now: sale price when set, else regular price. */
    public function effectivePrice(): float
    {
        return (float) ($this->sale_price ?? $this->price);
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }
}
