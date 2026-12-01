<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Master')
                ->columns(2)
                ->schema([
                    Select::make('business_id')
                        ->relationship('business', 'name')
                        ->required(),
                    TextInput::make('name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                    TextInput::make('slug')
                        ->required(),
                    TextInput::make('product_code')
                        ->label('Product / Catalogue Code'),
                    Select::make('category_id')
                        ->relationship('category', 'name')
                        ->searchable(),
                    Select::make('brand_id')
                        ->relationship('brand', 'name')
                        ->searchable(),
                    TextInput::make('base_mrp')
                        ->label('Base MRP (₹)')
                        ->numeric(),
                    TextInput::make('gst_rate')
                        ->label('GST (%)')
                        ->numeric()
                        ->default(18.0)
                        ->required(),
                    Textarea::make('short_description')
                        ->columnSpanFull(),
                    Textarea::make('full_description')
                        ->columnSpanFull(),
                    Toggle::make('is_featured')->default(false),
                    Toggle::make('is_new_arrival')->default(false),
                    Toggle::make('is_best_seller')->default(false),
                    Toggle::make('is_active')->default(true)->required(),
                ]),

            Section::make('Sellable Variants & Pricing')
                ->schema([
                    Repeater::make('variants')
                        ->relationship()
                        ->columns(4)
                        ->schema([
                            TextInput::make('sku')
                                ->label('SKU')
                                ->required(),
                            TextInput::make('variant_name')
                                ->label('Size / Finish / Variant'),
                            TextInput::make('mrp')
                                ->label('MRP (₹)')
                                ->numeric()
                                ->default(0),
                            TextInput::make('retail_price')
                                ->label('Retail Price (₹)')
                                ->numeric()
                                ->required(),
                            TextInput::make('dealer_price')
                                ->label('Dealer Price (₹)')
                                ->numeric()
                                ->required(),
                            TextInput::make('moq')
                                ->label('MOQ')
                                ->numeric()
                                ->default(1)
                                ->required(),
                            TextInput::make('packing_unit')
                                ->default('unit'),
                            Toggle::make('is_active')
                                ->default(true)
                                ->required(),
                        ]),
                ]),
            ]);
    }
}
