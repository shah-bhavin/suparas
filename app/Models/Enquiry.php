<?php

namespace App\Models;

use App\Models\EnquiryItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'user_id',
        'enquiry_number',
        'enquiry_type',
        'customer_name',
        'phone',
        'email',
        'pincode',
        'message',
        'status',
        'whatsapp_dispatched_at',
    ];

    protected $casts = [
        'whatsapp_dispatched_at' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(EnquiryItem::class);
    }
}