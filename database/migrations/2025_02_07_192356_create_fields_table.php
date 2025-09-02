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
        DigisolSchema::connection('sqlite')->create('fields', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('label');
            $table->string('type');
            $table->json('entry_types')->nullable()->default(null);
            $table->boolean('multiple_files')->default(false);
            $table->text('helper_text')->nullable();
            $table->string('default_value')->nullable();
            $table->string('placeholder')->nullable();
            $table->boolean('is_required')->default(false);
            $table->json('options')->nullable();
            $table->integer('component_id');
            $table->integer('sort_order')->default(0);
            $table->string('width')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreign('component_id')->references('id')->on('components')->onDelete('cascade');
            $table->json('show_on_variants')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('fields');
    }
};
