<?php

namespace App\Filament\Resources\CustomerBusinessDetails\Tables;

use App\Actions\Dealer\ApproveDealerAction;
use App\Models\CustomerBusinessDetail;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;


class CustomerBusinessDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('firm_name')->searchable()->sortable(),
                TextColumn::make('user.name')->label('Contact')->searchable(),
                TextColumn::make('gstin')->label('GSTIN')->searchable(),
                TextColumn::make('city')->sortable(),
                TextColumn::make('approval_status')->badge()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('approval_status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended',
                    ]),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->visible(fn (CustomerBusinessDetail $record): bool => $record->approval_status !== 'approved')
                    ->action(function (CustomerBusinessDetail $record): void {
                        $admin = Auth::user();
                        if (! $admin) {
                            return;
                        }
                        app(ApproveDealerAction::class)->execute($record, 'approved', $admin, 'Approved via Filament Admin');
                        Notification::make()->title('Dealer approved')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->visible(fn (CustomerBusinessDetail $record): bool => $record->approval_status !== 'rejected')
                    ->action(function (CustomerBusinessDetail $record): void {
                        $admin = Auth::user();
                        if (! $admin) {
                            return;
                        }
                        app(ApproveDealerAction::class)->execute($record, 'rejected', $admin, 'Rejected via Filament Admin');
                        Notification::make()->title('Dealer rejected')->warning()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
