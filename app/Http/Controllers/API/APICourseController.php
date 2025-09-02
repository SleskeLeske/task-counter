<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use Illuminate\Http\Request;

class APICourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Logic to list courses
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic to store a new course
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $course = Course::find($id);

        $apiReturn =  [
            'id' => $course->id,
            'name' => $course->name,
            'description' => $course->description,
            'slug' => $course->slug,
            'code' => $course->code,
            'created_at' => $course->created_at,
            'updated_at' => $course->updated_at,
            'deleted_at' => $course->deleted_at,
            'questions' => $course->questions->map(function ($question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'answers' => $question->answers->map(function ($answer) {
                        return [
                            'id' => $answer->id,
                            'answer' => $answer->answer,
                            'is_correct' => $answer->is_correct,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ];
        return response()->json($apiReturn);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update a specific course
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete a specific course
    }
}
