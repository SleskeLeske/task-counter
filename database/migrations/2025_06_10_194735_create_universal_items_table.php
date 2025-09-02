<?php

use App\Enums\UniversalType;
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
        DigisolSchema::connection('sqlite')->create('universal_items', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('type')->default(UniversalType::MENU);
            $table->string('link')->nullable(); // URL or route for the item
            $table->string('target')->default('_self'); // Target for the link, e.g., _blank, _self
            $table->string('position')->default('default'); // Position of the item, e.g., top, bottom, left, right
            $table->string('parent_id')->nullable(); // ID of the parent item for hierarchical structure
            $table->string('slug')->unique()->nullable(); // Unique slug for the item
            $table->string('image')->nullable(); // path for the item internally
            $table->string('image_url')->nullable(); // URL for the image
            $table->string('image_title')->nullable(); // Title for the image
            $table->string('image_description')->nullable(); // Description for the image
            $table->string('image_alt')->nullable(); // Alternative text for the image
            $table->string('image_caption')->nullable(); // Caption for the image
            $table->string('image_position')->default('left'); // Position of the image, e.g., left, right, center
            $table->string('image_size')->default('medium')->nullable(); // Size of the image, e.g., small, medium, large
            $table->string('image_author')->default('John Doe')->nullable(); // How the image should fit, e.g., cover, contain
            $table->string('icon')->nullable(); // Icon class or name
            $table->string('color')->nullable(); // Color for the item
            $table->string('status')->default('active'); // active, inactive, archived
            $table->string('user_id')->nullable(); // ID of the user who created the item
            $table->foreignId('universal_id')->constrained('universals')->onDelete('cascade'); // Foreign key to universals table
            $table->json('content')->nullable(); // JSON content for the item
            $table->integer('sort_order')->default(0); // Sort order for the item
            $table->boolean('is_visible')->default(true); // Visibility of the item
            $table->boolean('is_active')->default(true); // Active status of the item
            $table->boolean('is_editable')->default(true); // Whether the item can be edited
            $table->boolean('is_deletable')->default(true); // Whether the item can be deleted
            $table->softDeletes(); // Soft delete column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('universal_items');
    }
};
