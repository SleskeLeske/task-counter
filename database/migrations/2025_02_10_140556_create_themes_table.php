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
        DigisolSchema::connection('sqlite')->create('themes', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('file_name');
            $table->string('primary_color')->nullable();
            $table->string('styling_file')->nullable();
            $table->string('secondary_color')->nullable();
            $table->string('accent_color')->nullable();
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->string('link_color')->nullable();
            $table->string('link_hover_color')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_protected')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('themes');
    }
};
