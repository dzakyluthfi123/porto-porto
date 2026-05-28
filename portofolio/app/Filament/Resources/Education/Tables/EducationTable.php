<?php

namespace App\Filament\Resources\Education\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class EducationTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('institution_logo')
                    ->label('Logo')
                    ->circular(),
                TextColumn::make('institution')
                    ->label('Institusi')
                    ->searchable(),
                TextColumn::make('major')
                    ->label('Jurusan'),
                TextColumn::make('years')
                    ->label('Tahun')
                    ->state(fn ($record) => ($record->start_year ?? '?') . ' - ' . ($record->graduation_year ?? 'Present')),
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
