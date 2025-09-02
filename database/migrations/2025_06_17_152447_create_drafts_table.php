<?php

use App\Digisol\DigisolBlueprint;
use App\Facades\DigisolSchema;
use Illuminate\Database\Migrations\Migration;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('drafts', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('api_name')->nullable();
            $table->integer('entry_id')->nullable();
            $table->string('entry_type')->nullable();
            $table->string('model_name')->nullable();
            $table->json('data')->nullable();
            $table->revisions();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('drafts');
    }
};
