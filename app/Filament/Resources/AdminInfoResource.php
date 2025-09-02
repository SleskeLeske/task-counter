<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminInfoResource\Pages;
use App\Filament\Resources\AdminInfoResource\RelationManagers;
use App\Models\AdminInfo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdminInfoResource extends Resource
{
    protected static ?string $model = AdminInfo::class;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Navn'),
                Forms\Components\FileUpload::make('hero_image')
                    ->label('Bilde')
                    ->image(),
                Forms\Components\TextInput::make('hero_title')
                    ->label('Tittel'),
                Forms\Components\TextInput::make('hero_subtitle')
                    ->label('Beskrivelse'),
                Forms\Components\TextInput::make('instagram')
                    ->label('Instagram'),
                Forms\Components\TextInput::make('facebook')
                    ->label('Facebook'),
                Forms\Components\TextInput::make('twitter')
                    ->label('Twitter'),

                Forms\Components\TextInput::make('linkedin')
                    ->label('LinkedIn'),
                Forms\Components\TextInput::make('github')
                    ->label('GitHub'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->label('E-post'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->label('Telefon'),
                Forms\Components\TextInput::make('address')
                    ->label('Adresse'),
                /* Forms\Components\TextInput::make('about_title')
                    ->label('Om tittel'),
                Forms\Components\Textarea::make('about_description')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('about_image')
                    ->image(), */
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('hero_image'),
                Tables\Columns\TextColumn::make('hero_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('hero_subtitle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('instagram')
                    ->searchable(),
                Tables\Columns\TextColumn::make('facebook')
                    ->searchable(),
                Tables\Columns\TextColumn::make('twitter')
                    ->searchable(),
                Tables\Columns\TextColumn::make('linkedin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('github')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                    ->searchable(),
                Tables\Columns\TextColumn::make('about_title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('about_image'),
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
            'index' => Pages\ListAdminInfos::route('/'),
            'create' => Pages\CreateAdminInfo::route('/create'),
            'edit' => Pages\EditAdminInfo::route('/{record}/edit'),
        ];
    }
}
