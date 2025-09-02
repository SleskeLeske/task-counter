<?php

namespace App\Digisol\Resolvers;

use App\Enums\FieldableTypesEnum;
use App\Models\ComponentVariant;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;

class FormFieldResolver
{
    public static function resolveFilamentField($field)
    {

        /*TODO: Make into case loop */

        if ($field->type === 'text') {
            $filamentField = TextInput::make($field->name)->label($field->label)->placeholder($field->placeholder);
        }

        if ($field->type === 'textarea') {
            $filamentField = Textarea::make($field->name)->label($field->label)->placeholder($field->placeholder);
        }

        if ($field->type === 'richEditor') {
            $filamentField = RichEditor::make($field->name)
                ->label($field->label);
        }

        if ($field->type === 'number') {
            $filamentField = TextInput::make($field->name)->label($field->label)->placeholder($field->placeholder)
                ->numeric();
        }

        if ($field->type === 'email') {
            $filamentField = TextInput::make($field->name)->label($field->label)->placeholder($field->placeholder)
                ->email();
        }

        if ($field->type === 'tel') {
            $filamentField = TextInput::make($field->name)->label($field->label)
                ->tel();
        }

        if ($field->type === 'url') {
            $filamentField = TextInput::make($field->name)->label($field->label)->placeholder($field->placeholder)
                ->url();
        }

        if ($field->type === 'date') {
            $filamentField = DatePicker::make($field->name)->label($field->label);
        }

        if ($field->type === 'time') {
            $filamentField = TimePicker::make($field->name)->label($field->label);
        }

        if ($field->type === 'datetime') {
            $filamentField = DateTimePicker::make($field->name)->label($field->label);
        }

        if ($field->type === 'select') {
            $filamentField = Select::make($field->name)->label($field->label)
                ->options($field->options);
        }

        if ($field->type === 'checkbox') {
            $filamentField = Checkbox::make($field->name)->label($field->label);
        }

        if ($field->type === 'radio') {
            $options = [];

            $options = [];
            $descriptions  = [];

            //get options from field
            if (is_array($field->options)) {
                foreach ($field->options as $optionSet) {
                    $options[$optionSet['value']] = $optionSet['label'];
                }
            } else {
                $options = $field->options;
            }
            //get option descriptions from field
            if (is_array($field->options)) {
                foreach ($field->options as $optionSet) {
                    $descriptions[$optionSet['value']] = $optionSet['description'] ?? null;
                }
            }

            $filamentField = Radio::make($field->name)
                ->label($field->label)
                ->options($options)
                ->descriptions($descriptions);
        }

        if ($field->type === 'file') {
            $filamentField = FileUpload::make($field->name)->label($field->label);
        }

        if ($field->type === 'image') {
            $filamentField =  FileUpload::make($field->name)->label($field->label)
                ->image();
        }

        if ($field->type === 'color') {
            $filamentField = ColorPicker::make($field->name)->label($field->label);
        }
        if ($field->type === 'tags') {
            $filamentField = TagsInput::make($field->name)->label($field->label);
        }

        if ($field->type === 'keyValue') {
            $filamentField = KeyValue::make($field->name)->label($field->label);
        }

        if ($field->type === 'entry' || $field->type === 'entries') {

            $options = [];
            if ($field->entry_types == null) {
                $options = [];
            } elseif (is_array($field->entry_types)) {
                foreach ($field->entry_types as $entryType) {
                    /*TODO: Enten throw error hvis label ikke er satt, eller skap en klage på dette i filament formet. Gjerne begge */
                    $options[$entryType::$label] = $entryType::all()->mapWithKeys(fn($entry) => ["" . $entry->id . "," . $entryType => $entry->name])->toArray();
                }
            } else {
                $model = $field->entry_types;
                $options = $model::all();
            }


            $filamentField = Select::make($field->name)->label($field->label)->options(
                $options
            )->multiple($field->type === 'entries' ? true : false)
                ->searchable()
                ->preload()
                ->reactive();
        }
        try {
            return $filamentField->helperText($field->helper_text)
                ->required($field->is_required ?? false)
                ->default($field->default_value)
                ->hidden(function (callable $get) use ($field) {
                    $variant = ComponentVariant::find($get('variant') ?? null);
                    if ($variant === null || ($variant && $variant->fields->count() == 0)) {
                        //if no fields are selected, show all fields not marked as hidden
                        return $field->is_hidden ?? false;
                    } elseif ($variant && $variant->fields->contains('id', $field->id)) {
                        //if the field is selected in the variant and not marked as hidden, show it
                        return $field->is_hidden ?? false;
                    } else {
                        //if the field is not selected in the variant, hide it
                        return $field->is_hidden ?? true;
                    }
                })
                ->columnSpan($field->width ?? 12)
                ->live();
        } catch (\Throwable $e) {
            dd($e, $field);
        }
    }
}
