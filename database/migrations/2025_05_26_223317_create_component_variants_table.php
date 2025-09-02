<?php

use Illuminate\Database\Migrations\Migration;
use App\Digisol\DigisolBlueprint;
use App\Facades\DigisolSchema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('component_variants', function (DigisolBlueprint $table) {
            $table->id();
            $table->foreignId('component_id')
                ->constrained('components')
                ->onDelete('cascade');
            $table->string('name');
            $table->string('description')->nullable();
            /*Resolves uniqueness on component relationship*/
            $table->string('slug');
            $table->string('image')->nullable();
            $table->string('file_name')->nullable();
            $table->string('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('component_variants');
    }
};
