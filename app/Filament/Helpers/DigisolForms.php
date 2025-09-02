<?php

namespace App\Filament\Helpers;

use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Forms\Set;

class DigisolForms
{
    /* Extra model forms*/

    public static function getDraftsForm()
    {
        return [
            TextInput::make('title')
                ->label('Title')
                ->maxLength(255)
                ->columnSpanFull(),
            TextInput::make('description')
                ->label('Description')
                ->maxLength(255)
                ->columnSpanFull(),

        ];
    }

    public function getSeoForm()
    {
        return [
            TextInput::make('seo_title')
                ->label('SEO Title')
                ->maxLength(255)
                ->required()
                ->columnSpanFull(),
            TextInput::make('seo_description')
                ->label('SEO Description')
                ->maxLength(255)
                ->required()
                ->columnSpanFull(),
            TextInput::make('seo_keywords')
                ->label('SEO Keywords')
                ->maxLength(255)
                ->required()
                ->columnSpanFull(),
            Toggle::make('seo_noindex')
                ->label('SEO Noindex')
                ->default(false),
            FileUpload::make('seo_image')
                ->label('SEO Image')
                ->image(),


        ];
    }

    public static function nameAndSlug(bool $editableSlug = false): Section
    {
        return Section::make('Navn og Slug')
            ->schema([
                TextInput::make('name')
                    ->label('Name')
                    ->maxLength(255)
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $set('slug', Str::slug($get('name')));
                    })
                    ->columnSpan(8),
                TextInput::make('slug')
                    ->label('Slug')
                    ->live()
                    ->maxLength(255)
                    ->required()
                    ->columnSpan(4)
                    ->readOnly(!$editableSlug),
            ])->columns(12);
    }
}
