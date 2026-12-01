<?php

namespace App\Actions\Dealer;

use App\Models\CustomerBusinessDetail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterDealerAction
{
    /**
     * @param  array{
     *   name: string,
     *   email: string,
     *   phone?: ?string,
     *   password?: ?string,
     *   firm_name: string,
     *   business_type?: ?string,
     *   gstin?: ?string,
     *   pan?: ?string,
     *   billing_address?: ?string,
     *   city?: ?string,
     *   state?: ?string,
     *   pincode?: ?string
     * }  $data
     * @return array{user: User, business_detail: CustomerBusinessDetail}
     */
    public function execute(int $businessId, array $data, ?User $existingUser = null): array
    {
        return DB::transaction(function () use ($businessId, $data, $existingUser) {
            $user = $existingUser ?? User::create([
                'business_id' => $businessId,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password'] ?? bin2hex(random_bytes(12))),
                'customer_type' => 'b2b',
                'is_active' => true,
            ]);

            if (! $existingUser) {
                $user->forceFill([
                    'business_id' => $businessId,
                    'phone' => $data['phone'] ?? $user->phone,
                    'customer_type' => 'b2b',
                    'is_active' => true,
                ])->save();
            } else {
                $user->forceFill([
                    'business_id' => $user->business_id ?? $businessId,
                    'phone' => $data['phone'] ?? $user->phone,
                    'customer_type' => 'b2b',
                ])->save();
            }

            $detail = CustomerBusinessDetail::updateOrCreate(
                [
                    'business_id' => $businessId,
                    'user_id' => $user->id,
                ],
                [
                    'firm_name' => $data['firm_name'],
                    'business_type' => $data['business_type'] ?? 'dealer',
                    'gstin' => isset($data['gstin']) && $data['gstin'] !== '' ? strtoupper(trim($data['gstin'])) : null,
                    'pan' => isset($data['pan']) && $data['pan'] !== '' ? strtoupper(trim($data['pan'])) : null,
                    'billing_address' => $data['billing_address'] ?? null,
                    'city' => $data['city'] ?? null,
                    'state' => $data['state'] ?? null,
                    'pincode' => $data['pincode'] ?? null,
                    'approval_status' => 'pending',
                    'admin_remarks' => null,
                    'approved_at' => null,
                    'approved_by' => null,
                ]
            );

            return [
                'user' => $user->fresh('businessDetail'),
                'business_detail' => $detail,
            ];
        });
    }
}