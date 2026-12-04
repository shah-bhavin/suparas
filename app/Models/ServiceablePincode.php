<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceablePincode extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'delivery_zone_id',
        'pincode',
        'city',
        'override_charge',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function ($pincode) {

            $pincode->business_id = DeliveryZone::where(
                'id',
                $pincode->delivery_zone_id
            )->value('business_id');
        });
    }


    protected $casts = [
        'override_charge' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class, 'delivery_zone_id');
    }
}