<?php

namespace App\Filament\Resources\CustomerBusinessDetails\Pages;

use App\Filament\Resources\CustomerBusinessDetails\CustomerBusinessDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomerBusinessDetail extends EditRecord
{
    protected static string $resource = CustomerBusinessDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
