<?php

namespace App\Filament\Resources\DeliveryZones\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DeliveryZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('delivery_charge')->label('Charge')->money('INR')->sortable(),
                TextColumn::make('min_order_amount')->label('Min Order')->money('INR')->sortable(),
                // TextColumn::make('pincodes_count')->counts('pincodes')->label('Pincodes Count')->badge()->color('success'),
                // TextColumn::make('pincodes.pincode')
                //     ->label('Pincodes')
                //     ->badge()
                //     ->separator(','),
                TextColumn::make('pincodes')
                    ->label('Serviceable Pincodes')
                    ->state(
                        fn($record) => $record->pincodes
                            ->pluck('pincode')
                            ->implode(', ')
                    )
                    ->badge()
                    ->separator(','),
                TextColumn::make('estimated_delivery_text')->label('Delivery Note'),
                IconColumn::make('is_active')->boolean()->label('Active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
