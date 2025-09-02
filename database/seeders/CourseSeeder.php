<?php

namespace Database\Seeders;

use App\Models\Course\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $course = Course::create([
            'name' => 'Klasse B',
            'description' => 'Med klasse B kan du blant annet kjøre en personbil med eller uten tilhenger.',
            'slug' => 'klasse-b',
            'code' => 'C' . str_pad(1, 4, '0', STR_PAD_LEFT),
        ]);

        $question = $course->questions()->create([
            'question' => 'Hva er den maksimale tillatte totalvekten for en personbil med tilhenger?',
            'slug' => 'maksimal-tillat-totalvekt',
        ]);

        $question->answers()->create([
            'answer' => '3500 kg',
            'is_correct' => true,
            'slug' => 'svar-3500-kg',
        ]);

        $question->answers()->create([
            'answer' => '4000 kg',
            'is_correct' => false,
            'slug' => 'svar-4000-kg',
        ]);

        $question->answers()->create([
            'answer' => '4500 kg',
            'is_correct' => false,
            'slug' => 'svar-4500-kg',
        ]);
        $question->answers()->create([
            'answer' => '5000 kg',
            'is_correct' => false,
            'slug' => 'svar-5000-kg',
        ]);
    }
}
