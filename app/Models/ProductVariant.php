<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'product_id',
        'sku',
        'variant_name',
        'mrp',
        'retail_price',
        'dealer_price',
        'moq',
        'packing_unit',
        'weight_grams',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'mrp' => 'decimal:2',
        'retail_price' => 'decimal:2',
        'dealer_price' => 'decimal:2',
        'moq' => 'integer',
        'weight_grams' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function quantityTiers(): HasMany
    {
        return $this->hasMany(QuantityPriceTier::class);
    }

    public function warehouseStocks(): HasMany
    {
        return $this->hasMany(WarehouseStock::class);
    }
}