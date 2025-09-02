<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ThemeResource\Pages;
use App\Filament\Resources\ThemeResource\RelationManagers;
use App\Models\Theme;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Illuminate\Foundation\Console;

class ThemeResource extends Resource
{
    protected static ?string $model = Theme::class;

    protected static ?string $navigationGroup = 'Admin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Name')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()->live()->afterStateUpdated(function (Set $set, $state) {
                            $set('file_name', \Illuminate\Support\Str::snake($state));
                            $set('styling_file', \Illuminate\Support\Str::snake($state));
                        }),
                    Forms\Components\TextInput::make('label')
                        ->helperText('Will overwrite the name in the frontend'),
                    Forms\Components\TextInput::make('file_name')
                        ->required(),
                ]),
                Section::make('Description & other')->schema([
                    Forms\Components\TextInput::make('description'),
                    Forms\Components\TextInput::make('slug'),
                    Forms\Components\TextInput::make('styling_file')
                        ->helperText('Styling file name, e.g. theme.css')->required(),
                ]),
                Section::make('Style & Logo')->schema([
                    Forms\Components\ColorPicker::make('primary_color'),
                    Forms\Components\ColorPicker::make('secondary_color'),
                    Forms\Components\ColorPicker::make('accent_color'),
                    Forms\Components\ColorPicker::make('background_color'),
                    Forms\Components\ColorPicker::make('text_color'),
                    Forms\Components\ColorPicker::make('link_color'),
                    Forms\Components\ColorPicker::make('link_hover_color'),
                    Forms\Components\FileUpload::make('logo')->image(),
                ]),

                Section::make('Settings')->schema([
                    Forms\Components\TextInput::make('sort_order')
                        ->required()
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->required(),
                    Forms\Components\Toggle::make('is_protected')
                        ->required(),
                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                TextColumn::make('components.name')
                    ->badge()
                    ->separator(','),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListThemes::route('/'),
            'create' => Pages\CreateTheme::route('/create'),
            'edit' => Pages\EditTheme::route('/{record}/edit'),
        ];
    }
}
