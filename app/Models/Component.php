<?php

namespace App\Models;

use App\Livewire\VariantDisplay;
use DateTime;
use Dom\Text;
use Filament\Forms\Components\Actions\Action;
use App\Digisol\Resolvers\FieldResolver;
use App\Digisol\Resolvers\FormFieldResolver;
use App\Enums\FieldableTypesEnum;
use Illuminate\Support\Str;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\HtmlString;
use Spatie\Tags\HasTags;

class Component extends Model
{

    //Traits
    use HasTags;

    //Fillable and casts
    protected $fillable = [
        'name',
        'description',
        'fields',
        'theme_id',
        'slug',
        'page_id',
        'sort_order',
        'is_active',
        'file_name',
        'label',
    ];

    //Relationships
    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }


    /*Relationship with ComponentVariant model
     *
     * @var array
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ComponentVariant::class);
    }

    /*
        * Relationship with Theme model
        *
        * @var array
        */
    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /*    * Relationship with Field model
        *
        * @var array
        */
    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }

    /* Relationship with Page model
     *
     * @var Collection
     */
    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class);
    }


    //Filament builder resolvment
    /* Resolves the component's fields into an array of Filament blocks
     * This is used to generate the form fields in Filament
     *
     * @return array
     */
    public static function getFilamentBlocks(string $type = FieldableTypesEnum::Component): array
    {
        $blocks = [];
        if ($type == FieldableTypesEnum::Component) {
            foreach ($type::all()->sortBy('sort_order') as $entry) {
                $blocks[] = Block::make($entry->name)
                    ->label($entry->label ?? $entry->name)
                    ->schema(
                        function () use ($entry) {
                            return $entry->resolveFilamentFieldsArray();
                        }

                    );
            }
        }

        return $blocks;
    }


    /*  Resolves the component's fields into an array of Filament fields
        * This is used to generate the form fields in Filament
        *
        * @return array
        */
    public function resolveFilamentFieldsArray(): array
    {
        /*TODO: Respect field order  */
        $fields = [];



        if ($this->fields == null) {
            return $fields;
        }

        $fields[] = Hidden::make('theme_id')->default(fn() => $this->theme->id);

        foreach ($this->fields()->orderBy('sort_order')->get() as $field) {
            $fields[] = FormFieldResolver::resolveFilamentField($field);
        }

        /* Add variant field if variants is greater than 1 */
        if (isset($this->variants) && $this->variants->count() > 0) {
            $fields[] = Select::make('variant')
                ->label('Variant')
                ->placeholder('Default variant')
                ->selectablePlaceholder(true)
                ->live()
                ->columnSpan(12)
                ->selectablePlaceholder(false)
                ->options(
                    function () {
                        $options[null] = 'Default variant';
                        foreach ($this->variants as $variant) {
                            $options[$variant->id] = $variant->name;
                        }
                        return $options;
                    }
                );
            //get variant from selected variant id
            // add a livewire component to display the variant name and description


            $fields[] =
                Section::make('Variant Details')
                ->collapsible()
                ->columnSpan(12)
                ->headerActions([
                    Action::make('Preview')->icon('heroicon-o-eye')
                        ->url(function (Get $get) {
                            $variantId = $get('variant');
                            if (!$variantId) {
                                return '#';
                            }

                            $variant = $this->variants->find($variantId);

                            if (!$variant) {
                                return '#';
                            }

                            $component = $variant->component;

                            return route('components.variants.show', [
                                'component' => $component,
                                'variant' => $variant->slug,
                            ]);
                        })
                        ->openUrlInNewTab()
                        ->hidden(function (Get $get) {
                            return !$get('variant');
                        })->label('Preview Variant'),
                ])
                ->schema(function (Get $get) {
                    TextInput::make('variant')
                        ->label('Variant ID')
                        ->live()
                        ->disabled();
                    $variantId = $get('variant');

                    if ($variantId) {
                        $variant = $this->variants->find($variantId);

                        return [
                            Placeholder::make('variant_name')
                                ->content(function () use ($variant) {
                                    $variantImage = $variant->image;
                                    if (!$variantImage) {
                                        return new HtmlString($variant->name ?? 'No variant selected');
                                    }
                                    $image = asset($variantImage);
                                    return new HtmlString(($variant->name ?? 'No variant selected') . " - " . ($variant->description ?? 'No description available') . " <img src='{$image}'></img>");
                                }),

                        ];
                    }
                    return [];
                })->hidden(function (Get $get) {
                    return !$get('variant');
                });
        }

        /*ADD HIDDEN THEME FIELD */
        $fields[] = TextInput::make('theme_id')
            ->hidden()
            ->default($this->theme_id);

        /*ADD HIDDEN PAGE FIELD */

        $fields[] = TextInput::make('page_id')
            ->hidden()
            ->default($this->page_id);

        /*ADD HIDDEN FILE_NAME FIELD */

        $fields[] = TextInput::make('file_name')
            ->hidden()
            ->default($this->file_name);

        return array_filter($fields);
    }


    //Other methods
    public function getFolderNameSnakeAttribute()
    {
        return Str::lower(Str::snake($this->name));
    }

    public function getFolderNameCamelAttribute()
    {
        return ucfirst(Str::camel($this->name));
    }


    public function getFullFolderNameSnakeAttribute()
    {
        return $this->theme->folderNameSnake;
    }

    public function getComponentViewPathAttribute()
    {
        return '../resources/views/components/' . $this->theme->folderNameSnake . '/';
    }

    public function getComponentControllerPathAttribute()
    {
        return '../app/View/Components/' . ucfirst($this->theme->folderNameCamel) . '/';
    }
}
