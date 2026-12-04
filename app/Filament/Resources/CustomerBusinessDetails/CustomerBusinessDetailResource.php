<?php

namespace App\Filament\Resources\CustomerBusinessDetails;

use App\Filament\Resources\CustomerBusinessDetails\Pages\CreateCustomerBusinessDetail;
use App\Filament\Resources\CustomerBusinessDetails\Pages\EditCustomerBusinessDetail;
use App\Filament\Resources\CustomerBusinessDetails\Pages\ListCustomerBusinessDetails;
use App\Filament\Resources\CustomerBusinessDetails\Schemas\CustomerBusinessDetailForm;
use App\Filament\Resources\CustomerBusinessDetails\Tables\CustomerBusinessDetailsTable;
use App\Models\CustomerBusinessDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CustomerBusinessDetailResource extends Resource
{
    protected static ?string $model = CustomerBusinessDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $recordTitleAttribute = 'firm_name';

    public static function form(Schema $schema): Schema
    {
        return CustomerBusinessDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomerBusinessDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomerBusinessDetails::route('/'),
            'create' => CreateCustomerBusinessDetail::route('/create'),
            'edit' => EditCustomerBusinessDetail::route('/{record}/edit'),
        ];
    }
}
