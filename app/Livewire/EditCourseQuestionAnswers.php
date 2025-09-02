<?php

namespace App\Livewire;

use App\Models\Answer;
use App\Models\CourseQuestion;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Tables\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Component;

class EditCourseQuestionAnswers extends Component implements HasForms, HasTable
{

    use \Filament\Forms\Concerns\InteractsWithForms;
    use \Filament\Tables\Concerns\InteractsWithTable;

    public CourseQuestion $question;

    public function render()
    {
        return view('livewire.edit-course-question-answers');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('answer')
                    ->label('Svar')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Skriv inn svar her'),
                Toggle::make('is_correct')
                    ->label('Riktig svar'),
            ]);
    }


    public function table(Table $table): Table
    {
        return $table
            ->relationship(fn(): HasMany => $this->question->answers())
            ->columns([
                TextColumn::make('answer')
                    ->label('Svar')
                    ->sortable(),
                ToggleColumn::make('is_correct')
                    ->label('Riktig svar'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Opprettet')
                    ->sortable(),
            ])->headerActions([
                // Add any header actions if needed
            ])->actions([
                ActionsDeleteAction::make()
                    ->label('Slett svar')
                    ->successNotificationTitle('Svar slettet')
                    ->color('danger')
                    ->requiresConfirmation(),
            ])->bulkActions([
                // Define bulk actions if needed
            ])
            ->filters([
                // ...
            ])

            ->paginated(false);
    }
}
