<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerBusinessDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'user_id',
        'firm_name',
        'business_type',
        'gstin',
        'pan',
        'billing_address',
        'city',
        'state',
        'pincode',
        'approval_status',
        'admin_remarks',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function isApprovedDealer(): bool
    {
        return $this->approval_status === 'approved';
    }
}