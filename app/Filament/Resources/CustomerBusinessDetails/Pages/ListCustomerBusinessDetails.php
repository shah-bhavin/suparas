<?php

namespace App\Filament\Resources\CustomerBusinessDetails\Pages;

use App\Filament\Resources\CustomerBusinessDetails\CustomerBusinessDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomerBusinessDetails extends ListRecords
{
    protected static string $resource = CustomerBusinessDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
