<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Component;
use App\Models\Page;
use Faker\Provider\ar_EG\Text;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\Alignment;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Pboivin\FilamentPeek\Forms\Actions\InlinePreviewAction;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationGroup = 'Sider';

    public static function contentBuilderField()
    {

        return  Forms\Components\Builder::make('components')
            ->blocks(
                Component::getFilamentBlocks()
            )
            ->columnSpanFull()
            ->collapsible()
            ->addActionAlignment(Alignment::Start)
            ->reorderableWithButtons()
            ->cloneable();
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Actions::make([
                    InlinePreviewAction::make()
                        ->label('Rediger i forhåndsvisning')
                        ->icon('heroicon-o-eye')
                        ->builderName('components')->button(),
                ])->columnSpan(12),
                Tabs::make('tabs')->tabs([
                    Tab::make('Rediger sideinnhold')->schema([
                        self::contentBuilderField(),
                    ])->columns(12),
                    Tab::make('SEO')->schema([]),
                    Tab::make('Innstillinger')->schema([
                        Section::make('Navn og url')->columns(12)->schema([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->columnSpan(8),
                            Forms\Components\TextInput::make('slug')
                                ->label('URL')
                                ->columnSpan(4)
                                ->required(),
                        ]),
                        Section::make('Tema og layout')->columns(12)->schema([
                            Select::make('theme_id')
                                ->relationship(name: 'theme', titleAttribute: 'name')
                                ->selectablePlaceholder(false)
                                ->default(1)
                                ->label('Tema')
                                ->columnSpan(4),
                        ]),

                        Section::make('Andre innstillinger')->columns(12)->schema([


                            Forms\Components\Toggle::make('is_active')
                                ->label('Aktiv')
                                ->helperText('Hvis siden er inaktiv vil den ikke vises på nettsiden.')
                                ->columnSpan(4),
                            Forms\Components\Toggle::make('is_home')
                                ->label('Hjemmeside')
                                ->helperText('Hvis siden er satt som hjemmeside vil den under "/"-urlen.')
                                ->columnSpan(4),
                            Forms\Components\Toggle::make('is_protected')
                                ->label('Beskyttet')
                                ->helperText('Hvis siden er beskyttet vil den kreve innlogging for å vises.')
                                ->columnSpan(4),
                        ]),

                    ]),
                ])->columnSpan(8),
                Grid::make([
                    'default' => 4,
                ])->schema([
                    Section::make('Utkast')->schema([
                        Livewire::make('resource-draft-form'),
                    ])->columnSpan(4),
                    Section::make('SEO')->schema([
                        Forms\Components\TextInput::make('seo_title'),
                        Forms\Components\TextInput::make('seo_description'),
                        Forms\Components\TextInput::make('seo_keywords'),
                        Forms\Components\FileUpload::make('seo_image')
                            ->image(),
                    ])

                        ->collapsible()
                        ->collapsed(),
                ])->columnSpan(4),

            ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Tittel')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('URL')
                    ->prefix('/')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktiv')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_home')
                    ->label('Hjemmeside')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_protected')
                    ->label('Beskyttet')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->boolean(),
                Tables\Columns\TextColumn::make('seo_title')
                    ->label('SEO-tittel')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('seo_description')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('SEO-beskrivelse'),
                Tables\Columns\TextColumn::make('seo_keywords')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('SEO-nøkkelord'),
                Tables\Columns\ImageColumn::make('seo_image')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('theme.name')
                    ->label('Tema')
                    ->toggleable(isToggledHiddenByDefault: true)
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
