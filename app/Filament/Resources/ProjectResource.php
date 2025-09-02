<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationGroup = 'Innhold';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Prosjekt')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->label('Prosjektnavn')
                        ->placeholder('Skriv inn prosjektnavnet her'),
                    Forms\Components\Textarea::make('description')
                        ->columnSpanFull()
                        ->label('Beskrivelse')
                        ->placeholder('Skriv inn beskrivelsen her'),
                ]),
                Section::make('Dato')->schema([
                    Forms\Components\DatePicker::make('start_date')
                        ->label('Startdato')
                        ->placeholder('Velg startdato'),
                    Forms\Components\DatePicker::make('end_date')
                        ->label('Sluttdato')
                        ->placeholder('Velg sluttdato'),
                ]),
                Section::make('Detaljer')->schema([
                    Forms\Components\TextInput::make('url')
                        ->label('URL')
                        ->placeholder('Skriv inn URL-en her')
                        ->helperText('URL-en til prosjektet dersom det er relevant'),
                    Forms\Components\Select::make('status')->options([
                        'active' => 'Aktiv',
                        'inactive' => 'Inaktiv',
                    ]),
                    Forms\Components\FileUpload::make('image')
                        ->image(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
