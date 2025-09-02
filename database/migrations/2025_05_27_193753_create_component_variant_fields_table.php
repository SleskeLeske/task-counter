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
        DigisolSchema::connection('sqlite')->create('component_variant_fields', function (DigisolBlueprint $table) {
            $table->id();
            $table->foreignId('component_variant_id')
                ->constrained('component_variants')
                ->onDelete('cascade');
            $table->foreignId('field_id')
                ->constrained('fields')
                ->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('component_variant_fields');
    }
};
