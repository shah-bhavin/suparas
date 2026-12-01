<?php

namespace App\Livewire;

use App\Actions\Dealer\RegisterDealerAction;
use App\Models\Business;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DealerRegistrationPage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = '';

    public string $firm_name = '';

    public string $business_type = 'dealer';

    public string $gstin = '';

    public string $pan = '';

    public string $billing_address = '';

    public string $city = '';

    public string $state = 'Gujarat';

    public string $pincode = '';

    public bool $submitted = false;

    public ?string $approvalStatus = null;

    public function mount(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->name = (string) $user->name;
            $this->email = (string) $user->email;
            $this->phone = (string) ($user->phone ?? '');

            if ($user->businessDetail) {
                $detail = $user->businessDetail;
                $this->firm_name = (string) $detail->firm_name;
                $this->business_type = (string) ($detail->business_type ?? 'dealer');
                $this->gstin = (string) ($detail->gstin ?? '');
                $this->pan = (string) ($detail->pan ?? '');
                $this->billing_address = (string) ($detail->billing_address ?? '');
                $this->city = (string) ($detail->city ?? '');
                $this->state = (string) ($detail->state ?? 'Gujarat');
                $this->pincode = (string) ($detail->pincode ?? '');
                $this->approvalStatus = (string) $detail->approval_status;
            }
        }
    }

    public function register(RegisterDealerAction $action): void
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'firm_name' => ['required', 'string', 'min:2', 'max:180'],
            'business_type' => ['required', 'in:dealer,retailer,contractor,distributor'],
            'gstin' => ['nullable', 'string', 'max:20'],
            'pan' => ['nullable', 'string', 'max:20'],
            'billing_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
        ];

        if (! Auth::check()) {
            $rules['password'] = ['required', 'string', 'min:8', 'max:100'];
        }

        $validated = $this->validate($rules);

        $businessId = (int) (Business::where('slug', 'suparas')->value('id') ?? 1);

        $result = $action->execute($businessId, $validated, Auth::user());

        $this->submitted = true;
        $this->approvalStatus = (string) $result['business_detail']->approval_status;
    }

    public function render()
    {
        return view('livewire.dealer-registration-page');
    }
}