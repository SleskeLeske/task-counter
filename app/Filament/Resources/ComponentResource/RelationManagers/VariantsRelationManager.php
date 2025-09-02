<?php

namespace App\Filament\Resources\ComponentResource\RelationManagers;

use App\Models\ComponentVariant;
use Binafy\LaravelStub\Facades\LaravelStub;
use App\Models\Stub;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Navn og url')->columns(12)->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->columnSpan(8)
                        ->live(onBlur: true)
                        ->default($this->ownerRecord->name . ' variant ' . $this->ownerRecord->variants->count() + 1)
                        ->afterStateUpdated(function (Forms\Set $set, $state) {
                            $set('file_name', Str::kebab($state));
                            $set('slug', Str::slug($state));
                        }),
                    Forms\Components\TextInput::make('slug')
                        ->label('URL')
                        ->columnSpan(4)
                        ->default(Str::slug($this->ownerRecord->name . ' variant ' . ($this->ownerRecord->variants->count() + 1)))
                        ->required(),
                ]),
                Section::make('Beskrivelse')->columns(12)->schema([
                    Forms\Components\RichEditor::make('description')
                        ->maxLength(255)
                        ->nullable()->columnSpanFull(),
                ]),

                Section::make('Bilde')->columns(12)->schema([
                    FileUpload::make('image')
                        ->label('Last opp bilde')
                        ->image()
                        ->disk('public')
                        ->directory('components/variants')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->maxSize(1024) // 1MB
                        ->acceptedFileTypes(['image/*'])
                        ->columnSpanFull(),
                ]),
                Section::make('Innstillinger')->columns(12)->schema([
                    Forms\Components\TextInput::make('file_name')
                        ->required()
                        ->helperText('Filnavn brukt i koden, uten ekstensjon (.php)')
                        ->default(Str::lower($this->ownerRecord->name . '-variant-' . ($this->ownerRecord->variants->count() + 1)))
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('sort_order')
                        ->required()
                        ->numeric()
                        ->default(0)
                        ->helperText('Brukes for å sortere variantene i riktig rekkefølge')
                        ->columnSpanFull(),
                    /*TODO When is_default changes, it must be removed from all other variants. If this is the first variant, it is default.*/
                    Forms\Components\Toggle::make('is_default')
                        ->label('Standard variant')
                        ->default(false)
                        ->helperText('Marker denne varianten som standard')
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktiv')
                        ->default(true)
                        ->helperText('Om denne varianten er aktiv eller ikke')
                        ->columnSpanFull(),
                ]),

                Section::make('Felter')->schema([
                    Select::make('fields')
                        ->label('Velg felter')
                        ->multiple()
                        ->relationship('fields', 'name', function (Builder $query) {
                            //only return fields related to the component;
                            return $query
                                ->where('component_id', $this->ownerRecord->id)
                                ->orderBy('sort_order', 'asc');
                        })
                        ->createOptionForm(
                            FieldsRelationManager::getFilamentForm([Hidden::make('component_id')
                                ->default($this->ownerRecord->id)
                                ->required()])
                        )
                        ->preload()
                        ->columnSpanFull()
                        ->helperText('Velg hvilke felter som skal være tilgjengelige for denne varianten. Ingen valgte felter betyr at alle felter er tilgjengelige.'),
                ])->headerActions([
                    Action::make('Add all fields')
                        ->icon('heroicon-o-plus')
                        ->action(function (Forms\Set $set) {
                            $fields = $this->ownerRecord->fields->pluck('id')->toArray();
                            $set('fields', $fields);
                        })
                        ->color('primary')
                        ->button(),
                ])->columns(12),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Navn')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('URL'),
                Tables\Columns\TextColumn::make('file_name')
                    ->label('Filnavn')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->limit(50)
                    ->label('Beskrivelse')
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('Bilde'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Rekkefølge')
                    ->numeric(),
                Tables\Columns\IconColumn::make('is_default')
                    ->boolean()
                    ->label('Standard'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktiv'),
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
            ->headerActions([
                Tables\Actions\CreateAction::make()->after(
                    function (ComponentVariant $record) {

                        $viewPath = $record->component->componentViewPath;

                        /*
                    * Create the component view
                    */
                        LaravelStub::from(Stub::STUB_PATH . 'component.stub')
                            ->to($viewPath)
                            ->name($record->file_name)
                            ->ext('blade.php')
                            ->replaces([])
                            ->generateForce();
                    }
                )
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
