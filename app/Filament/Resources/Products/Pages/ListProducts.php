<?php

namespace App\Filament\Resources\Products\Pages;

use App\Actions\Catalogue\ImportCatalogueCsvAction;
use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importCsv')
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('csv_file')
                        ->label('Catalogue CSV File')
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes(['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel'])
                        ->required(),
                ])
                ->action(function (array $data, ImportCatalogueCsvAction $importAction): void {
                    $relativePath = (string) ($data['csv_file'] ?? '');
                    $fullPath = Storage::disk('local')->path($relativePath);

                    try {
                        $summary = $importAction->execute($fullPath, 'suparas');

                        Notification::make()
                            ->title('Catalogue CSV Imported')
                            ->body("Imported/Updated: {$summary['imported_variants']} variant(s), Skipped: {$summary['skipped_rows']}")
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('CSV Import Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            CreateAction::make(),
        ];
    }
}
