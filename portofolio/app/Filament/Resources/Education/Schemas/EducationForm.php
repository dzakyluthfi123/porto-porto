<?php

namespace App\Filament\Resources\Education\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class EducationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('institution_logo')
                    ->label('Logo Institusi')
                    ->image()
                    ->disk('public')
                    ->directory('education-logos')
                    ->visibility('public')
                    ->columnSpanFull(),
                TextInput::make('institution')
                    ->label('Nama Institusi')
                    ->required()
                    ->maxLength(255),
                TextInput::make('major')
                    ->label('Jurusan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('degree')
                    ->label('Gelar (jika ada)')
                    ->maxLength(255),
                TextInput::make('start_year')
                    ->label('Tahun Masuk')
                    ->numeric()
                    ->placeholder('Contoh: 2020'),
                TextInput::make('graduation_year')
                    ->label('Tahun Lulus')
                    ->numeric()
                    ->placeholder('Contoh: 2024'),
                TextInput::make('gpa')
                    ->label('IPK')
                    ->maxLength(255),
                TextInput::make('location_text')
                    ->label('Lokasi (Teks)')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
