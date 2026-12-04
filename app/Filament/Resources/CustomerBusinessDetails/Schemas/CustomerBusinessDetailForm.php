<?php

namespace App\Filament\Resources\CustomerBusinessDetails\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerBusinessDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Business & Approval Details')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('business_id')
                            ->relationship('business', 'name')
                            ->required(),
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required(),
                        TextInput::make('firm_name')->required(),
                        Select::make('business_type')
                            ->options([
                                'dealer' => 'Dealer',
                                'retailer' => 'Retailer',
                                'contractor' => 'Contractor',
                                'distributor' => 'Distributor',
                            ])
                            ->required(),
                        TextInput::make('gstin')->label('GSTIN'),
                        TextInput::make('pan')->label('PAN'),
                        TextInput::make('billing_address')->columnSpanFull(),
                        TextInput::make('city'),
                        TextInput::make('state'),
                        TextInput::make('pincode'),
                        Select::make('approval_status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'suspended' => 'Suspended',
                            ])
                            ->required(),
                        Textarea::make('admin_remarks')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
