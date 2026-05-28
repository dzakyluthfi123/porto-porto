<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('certificate_image')
                    ->label('Foto / Scan Sertifikat')
                    ->image()
                    ->disk('public')
                    ->directory('certificates')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('title')
                    ->label('Judul Sertifikat')
                    ->required()
                    ->maxLength(255),
                TextInput::make('issuer')
                    ->label('Penerbit / Penyelenggara')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
