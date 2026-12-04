<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Brand Details')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        Select::make('business_id')
                            ->relationship('business', 'name')
                            ->required(),
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required(),
                        Toggle::make('is_featured')->default(false),
                        Toggle::make('is_active')->default(true)->required(),
                        FileUpload::make('logo_path')
                            ->label('Brand Logo')
                            ->image()
                            ->disk('public')
                            ->directory('brands')
                            ->visibility('public')
                            ->imageEditor()
                            ->columnSpan(1),
                        Textarea::make('description')->columnSpanFull(),
                    ]),

            ]);
    }
}
