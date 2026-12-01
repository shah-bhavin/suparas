<?php

namespace App\Filament\Resources\DeliveryZones\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Delivery Zone Rules')
                ->columns(2)
                ->schema([
                    Select::make('business_id')
                        ->relationship('business', 'name')
                        ->required(),
                    TextInput::make('name')
                        ->label('Zone Name')
                        ->required(),
                    TextInput::make('delivery_charge')
                        ->label('Delivery Charge (₹)')
                        ->numeric()
                        ->default(0)
                        ->required(),
                    TextInput::make('min_order_amount')
                        ->label('Min Order Amount (₹)')
                        ->numeric()
                        ->default(0)
                        ->required(),
                    TextInput::make('free_delivery_threshold')
                        ->label('Free Delivery Above (₹)')
                        ->numeric(),
                    TextInput::make('estimated_delivery_text')
                        ->label('Delivery Window / Note'),
                    Toggle::make('is_active')
                        ->default(true)
                        ->required(),
                ]),

            Section::make('Serviceable Pincodes')
                ->schema([
                    Repeater::make('pincodes')
                        ->relationship()
                        ->columns(3)
                        ->schema([
                            TextInput::make('pincode')
                                ->required()
                                ->maxLength(6),
                            TextInput::make('city'),
                            Toggle::make('is_active')
                                ->default(true)
                                ->required(),
                        ]),
                ]),
            ]);
    }
}
