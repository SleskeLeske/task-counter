<?php

use Illuminate\Database\Migrations\Migration;
use App\Digisol\DigisolBlueprint;
use App\Facades\DigisolSchema;

return new class extends Migration
{
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('tags', function (DigisolBlueprint $table) {
            $table->id();

            $table->json('name');
            $table->json('slug');
            $table->string('type')->nullable();
            $table->integer('order_column')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        DigisolSchema::connection('sqlite')->create('taggables', function (DigisolBlueprint $table) {
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();

            $table->morphs('taggable');

            $table->unique(['tag_id', 'taggable_id', 'taggable_type']);
        });
    }

    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('taggables');
        DigisolSchema::connection('sqlite')->dropIfExists('tags');
    }
};
