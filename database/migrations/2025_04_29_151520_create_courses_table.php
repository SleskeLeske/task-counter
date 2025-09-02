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
        DigisolSchema::connection('sqlite')->create('courses', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('type')->default('free'); // 'free', 'paid', 'subscription'
            $table->string('status')->default('active'); // 'active', 'inactive', 'archived'
            $table->string('duration')->nullable();
            $table->string('image')->nullable();
            $table->string('level')->nullable();
            $table->string('language')->nullable();
            $table->json('article')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('code')->unique();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('courses');
    }
};
