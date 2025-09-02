<?php

namespace App\Filament\Resources\ComponentResource\RelationManagers;

use Illuminate\Support\Str;
use App\Enums\WidthsEnum;
use App\Models\Field;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Table;
use HaydenPierce\ClassFinder\ClassFinder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'fields';

    public static function getFilamentForm($additionalFields = []): array
    {
        return [
            Section::make('Navn')->schema([
                TextInput::make('label')
                    ->label('Merkelapp')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                        $set('name', Str::snake($state));
                        $set('file_name', Str::kebab($state));
                    })
                    ->helperText('Vises til brukeren'),
                TextInput::make('name')
                    ->label('Feltnavn')
                    ->required()
                    ->helperText('Brukes i koden'),
            ]),

            Section::make('Type')->schema([
                Select::make('type')->required()->options(
                    Field::types()
                )
                    ->live()
                    ->label('Type')
                    ->helperText('Velg type felt')
                    ->afterStateUpdated(function (Forms\Set $set) {
                        $set('entry_types', null);
                    }),

                Select::make('entry_types')->options(
                    function () {
                        $array = [];
                        $models = ClassFinder::getClassesInNamespace('App\\Models');
                        foreach ($models as $model) {
                            if (is_subclass_of($model, 'Illuminate\Database\Eloquent\Model')) {
                                $array[$model] = $model;
                            }
                        }
                        return $array;
                    }

                )
                    ->visible(fn(Get $get) => $get('type') == 'entry' || $get('type') == 'entries')
                    ->label('Velg model type')
                    ->multiple(function (Get $get) {
                        return $get('type') == 'entries';
                    })
                    ->helperText('Velg model type(r) for feltet')
                    ->live(),

                Repeater::make('options')
                    ->label('Alternativer')->schema([
                        TextInput::make('value')
                            ->label('Verdi')
                            ->required()
                            ->helperText('Brukes i koden'),
                        TextInput::make('label')
                            ->label('Merkelapp')
                            ->required()
                            ->helperText('Vises til brukeren'),
                        TextInput::make('description')
                            ->label('Beskrivelse')
                            ->helperText('Vises til brukeren'),
                        Select::make('width')->options(
                            function () {
                                return WidthsEnum::toArrayWithDescriptions();
                            }
                        ),
                    ])
                    ->visible(fn(Get $get) => $get('type') == 'select' || $get('type') == 'radio'),

                Toggle::make('multiple_files')
                    ->label('Flere filer')
                    ->default(false)
                    ->hidden(fn(callable $get) => $get('type') !== 'file' && $get('type') !== 'image')
                    ->helperText('Tillat opplasting av flere filer'),
            ]),
            Section::make('Innstillinger')->schema([
                TextInput::make('order')
                    ->label('Rekkefølge')
                    ->numeric()
                    ->default(0)
                    ->helperText('Rekkefølge i forhold til andre felter'),
                Checkbox::make('is_required')
                    ->label('Påkrevd'),
                TextInput::make('default_value')
                    ->label('Standardverdi')
                    ->live(),
            ]),

            Section::make('Tekster')->schema([
                TextInput::make('helper_text')
                    ->label('Hjelpetekst'),
                TextInput::make('placeholder')
                    ->label('Plassholder'),
            ]),

            Section::make('Additional Fields')->schema($additionalFields),



        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema($this->getFilamentForm());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->columns([
                Tables\Columns\TextColumn::make('label'),
                SelectColumn::make('width')->options(function () {
                    return WidthsEnum::toArrayWithDescriptions();
                })
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
                Action::make('Preview form')->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->form(
                        [
                            Section::make('Preview Form')
                                ->schema(
                                    $this->getOwnerRecord()->resolveFilamentFieldsArray()
                                )
                                ->columns(12)
                                ->columnSpanFull()
                                ->description('Preview the component form with the current fields and their widths')
                                ->icon('heroicon-o-eye')
                                ->disabled()
                        ]
                    )
                    ->action(function () {})
                    ->requiresConfirmation(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn(Action $action, bool $isReordering) => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            );;
    }
}
