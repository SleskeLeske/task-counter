<?php

namespace App\Filament\Resources;

use Filament\Tables\Actions\Action;

use App\Enums\WidthsEnum;
use Illuminate\Support\Str;
use App\Filament\Resources\ComponentResource\Pages;
use App\Filament\Resources\ComponentResource\RelationManagers;
use App\Models\Component;
use App\Models\Theme;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ComponentResource extends Resource
{
    protected static ?string $model = Component::class;

    protected static ?string $navigationGroup = 'Admin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Name')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (callable $set, $state) {
                            $set('file_name', Str::kebab($state));
                        }),
                    Forms\Components\TextInput::make('label')->helperText('Will overwrite the name in the frontend'),
                    Forms\Components\TextInput::make('file_name')
                        ->required()
                        ->live()
                        ->helperText('Filename used in code'),
                ]),


                Section::make('Other')->schema([
                    Select::make('theme_id')
                        ->relationship('theme', 'name')
                        ->default(Theme::where('id', Theme::DEFAULT_THEME_ID)->first()->id)
                        ->required(),

                    Forms\Components\TextInput::make('sort_order')
                        ->required()
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->required(),
                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('label')
                    ->searchable(),
                TextColumn::make('file_name')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('theme.name')
                    ->label('Theme')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('theme_id')
                    ->multiple()
                    ->label('Theme')
                    ->options(Theme::all()->pluck('name', 'id'))
                    ->placeholder('All Themes')
                    ->default(fn() => Theme::all()->count() ===  1 ? [Theme::where('id', Theme::DEFAULT_THEME_ID)->first()->id] : null)
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function (Collection $records) {
                            foreach ($records as $record) {
                                $controllerPath = $record->componentControllerPath . ucfirst(Str::camel($record->file_name)) . '.php';
                                $viewPath = $record->componentViewPath . $record->file_name . '.blade.php';

                                unlinkFile($controllerPath);
                                unlinkFile($viewPath);
                            }
                            return;
                        }),
                ]),
            ])
            ->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn(Action $action, bool $isReordering) => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            );
    }

    public static function getRelations(): array
    {
        return [
            'fields' => RelationManagers\FieldsRelationManager::class,
            'variants' => RelationManagers\VariantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComponents::route('/'),
            'create' => Pages\CreateComponent::route('/create'),
            'edit' => Pages\EditComponent::route('/{record}/edit'),
        ];
    }
}
