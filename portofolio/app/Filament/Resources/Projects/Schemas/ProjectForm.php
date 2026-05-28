<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Proyek')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (\Filament\Schemas\Components\Utilities\Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                TextInput::make('slug')
                    ->label('Slug / URL')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->dehydrated(),
                FileUpload::make('thumbnail')
                    ->label('Thumbnail Proyek')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                Grid::make(2)
                    ->schema([
                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                'Januari' => 'Januari',
                                'Februari' => 'Februari',
                                'Maret' => 'Maret',
                                'April' => 'April',
                                'Mei' => 'Mei',
                                'Juni' => 'Juni',
                                'Juli' => 'Juli',
                                'Agustus' => 'Agustus',
                                'September' => 'September',
                                'Oktober' => 'Oktober',
                                'November' => 'November',
                                'Desember' => 'Desember',
                            ]),
                        TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->length(4),
                        Toggle::make('is_opensource')
                            ->label('Open Source?')
                            ->live()
                            ->inline(false),
                        TextInput::make('github_link')
                            ->label('GitHub Repository Link')
                            ->url()
                            ->required(fn (callable $get) => $get('is_opensource'))
                            ->visible(fn (callable $get) => $get('is_opensource'))
                            ->placeholder('https://github.com/username/repo')
                            ->prefix('github.com/')
                            ->columnSpanFull(),
                    ]),
                TextInput::make('link')
                    ->label('Link Website / Lainnya (Opsional)')
                    ->url()
                    ->placeholder('https://example.com')
                    ->columnSpanFull(),
                Textarea::make('short_description.id')
                    ->label('Deskripsi Singkat (ID)')
                    ->required()
                    ->rows(2)
                    ->live(debounce: 1000)
                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, ?string $state) {
                        if (empty($state)) {
                            $set('short_description.en', null);
                        } else {
                            $translator = new class { use \App\Traits\TranslateTrait; };
                            $translations = $translator->handleTranslation($state);
                            if (!empty($translations['en'])) $set('short_description.en', $translations['en']);
                        }
                    })
                    ->columnSpanFull(),
                Textarea::make('short_description.en')
                    ->label('Deskripsi Singkat (EN)')
                    ->rows(2)
                    ->helperText(new \Illuminate\Support\HtmlString('<span wire:loading class="text-primary-500 animate-pulse" style="font-size: 0.875rem;">Loading...</span>'))
                    ->extraInputAttributes([
                        'wire:loading.attr' => 'disabled',
                        'wire:loading.class' => 'opacity-50 animate-pulse',
                    ])
                    ->columnSpanFull(),
                RichEditor::make('blog_content.id')
                    ->label('Konten Blog / Detail Proyek (ID)')
                    ->live(debounce: 1000)
                    ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, ?string $state) {
                        if (empty($state) || trim(strip_tags($state)) === '') {
                            $set('blog_content.en', null);
                        } else {
                            $translator = new class { use \App\Traits\TranslateTrait; };
                            $translations = $translator->handleTranslation($state);
                            if (!empty($translations['en'])) $set('blog_content.en', $translations['en']);
                        }
                    })
                    ->columnSpanFull(),
                RichEditor::make('blog_content.en')
                    ->label('Konten Blog / Detail Proyek (EN)')
                    ->helperText(new \Illuminate\Support\HtmlString('<span wire:loading class="text-primary-500 animate-pulse" style="font-size: 0.875rem;">Loading...</span>'))
                    ->extraAttributes([
                        'wire:loading.class' => 'opacity-50 pointer-events-none',
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
