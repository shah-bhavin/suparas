<?php

namespace App\Actions\Dealer;

use App\Models\CustomerBusinessDetail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ApproveDealerAction
{
    public function execute(
        CustomerBusinessDetail $detail,
        string $status,
        User $adminUser,
        ?string $remarks = null
    ): CustomerBusinessDetail {
        $allowedStatuses = ['pending', 'approved', 'rejected', 'suspended'];

        if (! in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Invalid dealer approval status: {$status}");
        }

        return DB::transaction(function () use ($detail, $status, $adminUser, $remarks) {
            $isApproved = $status === 'approved';

            $detail->update([
                'approval_status' => $status,
                'admin_remarks' => $remarks,
                'approved_at' => $isApproved ? now() : null,
                'approved_by' => $isApproved ? $adminUser->id : null,
            ]);

            if ($isApproved && $detail->user) {
                $detail->user->forceFill([
                    'customer_type' => 'b2b',
                ])->save();
            }

            return $detail->fresh();
        });
    }
}