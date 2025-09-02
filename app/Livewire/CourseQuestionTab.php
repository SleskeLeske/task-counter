<?php

namespace App\Livewire;

use App\Livewire\EditCourseQuestionAnswers;
use App\Models\Course\Course;
use App\Models\Course\CourseQuestion;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Contracts\View\View;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Component;

class CourseQuestionTab extends Component implements HasForms, HasTable
{
    use \Filament\Forms\Concerns\InteractsWithForms;
    use \Filament\Tables\Concerns\InteractsWithTable;

    public $course;

    public function render()
    {
        return view('livewire.course-question-tab');
    }

    public function table(Table $table): Table
    {
        return $table
            ->relationship(fn(): HasMany => $this->course->questions())
            ->columns([
                TextColumn::make('question'),
                TextColumn::make('answers_count')->counts('answers')
                    ->label('Antall svar')
                    ->sortable(),
                TextColumn::make('correctAnswer.answer')
                    ->label('Riktig svar')
                    ->sortable()


            ])
            ->filters([
                // ...
            ])
            ->actions([
                Action::make('Add answer')
                    ->label(function (CourseQuestion $question) {
                        // Show the action only if there are less than 4 answers
                        return $question->answers()->count() < 4 ? 'Legg til/rediger svar' : 'Legg til/rediger svar (Maksimalt antall svar nådd)';
                    })
                    ->form([
                        Livewire::make(EditCourseQuestionAnswers::class, function (CourseQuestion $question) {
                            return [
                                'question' => $question,
                                'lazy' => true,
                            ];
                        })
                            ->lazy()
                            ->columnSpanFull(),
                        TextInput::make('answer')
                            ->label(function (CourseQuestion $question) {
                                // Show the label only if there are less than 4 answers
                                return $question->answers()->count() < 4 ? 'Svar' : 'Maksimalt antall svar nådd';
                            })
                            ->validationMessages([
                                'required' => 'The :attribute field is required, or you have reached the maximum number of answers. Delete an answer to add a new one.',
                            ])
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Skriv inn svar her'),
                        Toggle::make('is_correct')
                            ->label('Riktig svar'),
                    ])
                    ->disabledForm(function (CourseQuestion $question) {
                        // Disable the action if there are already 4 answers
                        return $question->answers()->count() >= 4;
                    })
                    ->action(function (array $data, CourseQuestion $question) {
                        $question->answers()->create([
                            'answer' => $data['answer'],
                            'is_correct' => $data['is_correct'] ?? false,
                        ]);
                    })

            ])
            ->bulkActions([
                // ...
            ])->headerActions([
                CreateAction::make()
                    ->label('Legg til spørsmål')
                    ->form([
                        Textarea::make('question')
                            ->required()
                            ->label('Spørsmål'),


                    ])
                    ->action(function (array $data) {
                        CourseQuestion::create([
                            'course_id' => $this->course->id,
                            'question' => $data['question'],
                        ]);
                    }),
            ])
            ->paginated(false);
    }
}
