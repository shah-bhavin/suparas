<?php

namespace App\Models;

use App\Models\ServiceablePincode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'name',
        'delivery_charge',
        'min_order_amount',
        'free_delivery_threshold',
        'estimated_delivery_text',
        'is_active',
    ];

    protected $casts = [
        'delivery_charge' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'free_delivery_threshold' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function pincodes(): HasMany
    {
        return $this->hasMany(ServiceablePincode::class, 'delivery_zone_id');
    }
}
