<?php

namespace App\Filament\Resources\Enquiries\Tables;

use App\Models\Enquiry;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->sortable(),
                TextColumn::make('parent_name')
                    ->label('Parent')
                    ->description(fn (Enquiry $record) => $record->phone)
                    ->searchable(['parent_name', 'phone']),
                TextColumn::make('child_name')
                    ->label('Child')
                    ->description(fn (Enquiry $record) => $record->childAge())
                    ->searchable(),
                TextColumn::make('programme')
                    ->label('Care')
                    ->formatStateUsing(fn (string $state) => ['full_day' => 'Full day', 'half_day' => 'Half day', 'not_sure' => 'Not sure'][$state] ?? $state)
                    ->badge(),
                TextColumn::make('start_term')
                    ->label('Start')
                    ->formatStateUsing(fn (?string $state) => Enquiry::START_TERMS[$state] ?? $state)
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Enquiry::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'new' => 'warning',
                        'contacted' => 'info',
                        'visited' => 'primary',
                        'booked' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options(Enquiry::STATUSES),
                SelectFilter::make('programme')->label('Care')->options(Enquiry::PROGRAMMES),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
