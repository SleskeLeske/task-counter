<?php

namespace App\Console\Commands;

use App\Models\Course\Answer;
use App\Models\Course\Course;
use App\Models\Course\CourseQuestion;
use Database\Factories\CourseFactory;
use Illuminate\Console\Command;

class CreateCourseTestData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create-course-test-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test data for courses';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $this->info('Creating test data for courses...');
        // Create a course with 50 questions, each having 4 answers
        $course = Course::factory()
            ->count(1)
            ->has(
                CourseQuestion::factory()
                    ->count(50)
                    ->has(Answer::factory()->count(4), 'answers'),
            )
            ->create();

        //Assign one random answer as is_correct
        $course = Course::first();

        $course->questions->each(function ($question) {
            $question->answers()->inRandomOrder()->first()->update(['is_correct' => true]);
        });
        try {
            $this->info('Test data created successfully!');
            $this->info('Course ID: ' . $course->id);
            $this->info('Number of questions: ' . $course->questions->count());
            $this->info('Number of answers per question: ' . $course->questions->first()->answers->count());
            $this->info('You can now access the course at: ' . route('courses.show', ['course' => $course->id]));
        } catch (\Exception $e) {
            $this->error('An error occurred while displaying test data success messages: ' . $e->getMessage());
            return 1;
        }
    }
}
