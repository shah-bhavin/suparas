<?php

namespace App\Filament\Resources\CustomerBusinessDetails\Pages;

use App\Filament\Resources\CustomerBusinessDetails\CustomerBusinessDetailResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomerBusinessDetail extends CreateRecord
{
    protected static string $resource = CustomerBusinessDetailResource::class;
}
