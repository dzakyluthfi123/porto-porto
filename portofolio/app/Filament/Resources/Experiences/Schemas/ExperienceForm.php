<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('company_logo')
                    ->label('Logo Perusahaan')
                    ->image()
                    ->disk('public')
                    ->directory('experience-logos')
                    ->visibility('public')
                    ->columnSpanFull(),
                TextInput::make('company')
                    ->label('Nama Perusahaan / Organisasi')
                    ->required()
                    ->maxLength(255),
                TextInput::make('position')
                    ->label('Posisi / Jabatan')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description.id')
                    ->label('Deskripsi Pekerjaan / Tanggung Jawab (ID)')
                    ->rows(3)
                    ->live(debounce: 1000)
                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, ?string $state) {
                        if (empty($state)) {
                            $set('description.en', null);
                        } else {
                            $translator = new class { use \App\Traits\TranslateTrait; };
                            $translations = $translator->handleTranslation($state);
                            if (!empty($translations['en'])) $set('description.en', $translations['en']);
                        }
                    })
                    ->columnSpanFull(),
                Textarea::make('description.en')
                    ->label('Deskripsi Pekerjaan / Tanggung Jawab (EN)')
                    ->rows(3)
                    ->helperText(new \Illuminate\Support\HtmlString('<span wire:loading class="text-primary-500 animate-pulse" style="font-size: 0.875rem;">Loading...</span>'))
                    ->extraInputAttributes([
                        'wire:loading.attr' => 'disabled',
                        'wire:loading.class' => 'opacity-50 animate-pulse',
                    ])
                    ->columnSpanFull(),
                TextInput::make('location_text')
                    ->label('Lokasi (Teks)')
                    ->required()
                    ->maxLength(255),

                TextInput::make('start_date')
                    ->label('Mulai (Bulan/Tahun)')
                    ->placeholder('Contoh: Jan 2020')
                    ->required()
                    ->maxLength(255),
                TextInput::make('end_date')
                    ->label('Selesai (Bulan/Tahun)')
                    ->placeholder('Contoh: Sekarang atau Des 2023')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status Kerja')
                    ->options([
                        'Tetap' => 'Tetap',
                        'Kontrak' => 'Kontrak',
                        'Magang' => 'Magang',
                    ])
                    ->required(),
            ]);
    }
}
