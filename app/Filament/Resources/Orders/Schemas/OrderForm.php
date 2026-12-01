<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Summary & Status')
                ->columns(3)
                ->schema([
                    TextInput::make('order_number')->disabled(),
                    TextInput::make('pricing_mode')->label('Pricing Mode')->disabled(),
                    TextInput::make('delivery_pincode')->label('Pincode')->disabled(),
                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'packed' => 'Packed',
                            'dispatched' => 'Dispatched',
                            'delivered' => 'Delivered',
                            'cancelled' => 'Cancelled',
                        ])
                        ->required(),
                    Select::make('payment_status')
                        ->options([
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'failed' => 'Failed',
                            'refunded' => 'Refunded',
                        ])
                        ->required(),
                    TextInput::make('subtotal')->numeric()->disabled(),
                    TextInput::make('delivery_charge')->numeric()->disabled(),
                    TextInput::make('grand_total')->numeric()->disabled(),
                    Textarea::make('notes')->columnSpanFull(),
                ]),

            Section::make('Order Line Items')
                ->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->disabled()
                        ->columns(5)
                        ->schema([
                            TextInput::make('sku'),
                            TextInput::make('product_name'),
                            TextInput::make('variant_summary'),
                            TextInput::make('quantity'),
                            TextInput::make('line_total'),
                        ]),
                ]),
            ]);
    }
}
