<?php

use App\Digisol\DigisolBlueprint;
use Illuminate\Database\Migrations\Migration;
use App\Facades\DigisolSchema;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('answers', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->string('explanation')->nullable();
            $table->integer('course_question_id')->unsigned()->nullable();
            $table->sluggable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
