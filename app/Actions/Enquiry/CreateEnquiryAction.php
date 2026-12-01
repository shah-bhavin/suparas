<?php

namespace App\Actions\Enquiry;

use App\Models\Enquiry;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateEnquiryAction
{
    /**
     * @param  array{
     *   enquiry_type?: string,
     *   customer_name: string,
     *   phone: string,
     *   email?: ?string,
     *   pincode?: ?string,
     *   message?: ?string,
     *   items: array<int, array{
     *     product_variant_id?: ?int,
     *     sku?: ?string,
     *     product_name: string,
     *     quantity: int,
     *     expected_price?: ?float,
     *     notes?: ?string
     *   }>
     * }  $payload
     * @return array{enquiry: Enquiry, whatsapp_message: string}
     */
    public function execute(int $businessId, array $payload, ?User $user = null): array
    {
        $enquiry = DB::transaction(function () use ($businessId, $payload, $user) {
            $enquiryNumber = 'ENQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $created = Enquiry::create([
                'business_id' => $businessId,
                'user_id' => $user?->id,
                'enquiry_number' => $enquiryNumber,
                'enquiry_type' => $payload['enquiry_type'] ?? 'product',
                'customer_name' => $payload['customer_name'],
                'phone' => $payload['phone'],
                'email' => $payload['email'] ?? null,
                'pincode' => $payload['pincode'] ?? null,
                'message' => $payload['message'] ?? null,
                'status' => 'new',
            ]);

            foreach ($payload['items'] as $item) {
                $variantId = $item['product_variant_id'] ?? null;
                $sku = $item['sku'] ?? null;

                if ($variantId && ! $sku) {
                    $sku = ProductVariant::query()->whereKey($variantId)->value('sku');
                }

                $created->items()->create([
                    'product_variant_id' => $variantId,
                    'sku' => $sku,
                    'product_name' => $item['product_name'],
                    'quantity' => max(1, (int) $item['quantity']),
                    'expected_price' => $item['expected_price'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $created->load('items');
        });

        $lines = [
            "SUPARAS Enquiry Ref: {$enquiry->enquiry_number}",
            "Name: {$enquiry->customer_name}",
            "Phone: {$enquiry->phone}",
            $enquiry->pincode ? "Pincode: {$enquiry->pincode}" : null,
            'Items:',
        ];

        foreach ($enquiry->items as $item) {
            $skuPart = $item->sku ? " [SKU: {$item->sku}]" : '';
            $lines[] = "- {$item->product_name}{$skuPart} | Qty: {$item->quantity}";
        }

        if ($enquiry->message) {
            $lines[] = "Notes: {$enquiry->message}";
        }

        return [
            'enquiry' => $enquiry,
            'whatsapp_message' => implode("\n", array_filter($lines)),
        ];
    }
}