<?php

use App\Enums\StatusEnum;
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
        DigisolSchema::connection('sqlite')->create('structures', function (DigisolBlueprint $table) {
            $table->base();
            $table->string('description')->nullable();
            $table->json('fields')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('code')->unique()->nullable();
            $table->integer('status')->default(StatusEnum::Active);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('structures');
    }
};
