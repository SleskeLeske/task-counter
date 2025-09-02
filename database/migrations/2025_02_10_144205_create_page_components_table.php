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
        DigisolSchema::connection('sqlite')->create('page_components', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('page_id');
            $table->integer('component_id');
            $table->foreign('page_id')->references('id')->on('pages');
            $table->foreign('component_id')->references('id')->on('components');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('page_components');
    }
};
