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
        DigisolSchema::connection('sqlite')->create('permissions', function (DigisolBlueprint $table) {
            $table->base();
            
            /*Other custom fields*/

            $table->orderable();
            $table->sluggable();
            $table->editable();
            $table->seo();
            $table->draftable();
            $table->revisions();
            $table->countableViews();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('permissions');
    }
};
