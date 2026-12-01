<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'product_variant_id',
        'available_qty',
        'reserved_qty',
        'low_stock_threshold',
    ];

    protected $casts = [
        'available_qty' => 'integer',
        'reserved_qty' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function sellableQty(): int
    {
        return max(0, $this->available_qty - $this->reserved_qty);
    }
}