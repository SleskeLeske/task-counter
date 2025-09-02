<?php

use Illuminate\Database\Migrations\Migration;
use App\Digisol\DigisolBlueprint;
use App\Facades\DigisolSchema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /*TODO: Fill fields*/
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('articles', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->json('content')->nullable();
            $table->string('image')->nullable();

            $table->integer('user_id')
                ->unsigned()
                ->nullable();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            $table->integer('category_id')
                ->unsigned()
                ->nullable();
            $table->foreign('category_id')
                ->references('id')
                ->on('article_categories')
                ->onDelete('set null');
            $table->integer('status')
                ->unsigned()
                ->default(0); // 0 = draft, 1 = published, 2 = archived
            $table->integer('views')
                ->unsigned()
                ->default(0); // Number of views for the article
            $table->integer('likes')
                ->unsigned()
                ->default(0); // Number of likes for the article
            $table->integer('dislikes')
                ->unsigned()
                ->default(0); // Number of dislikes for the article
            $table->integer('comments_count')
                ->unsigned()
                ->default(0); // Number of comments for the article
            $table->integer('reading_time')
                ->unsigned()
                ->default(0); // Estimated reading time in minutes
            $table->integer('priority')
                ->unsigned()
                ->default(0); // Priority for sorting articles, higher number means higher priority
            $table->boolean('is_featured')
                ->default(false); // Whether the article is featured or not
            $table->boolean('is_pinned')
                ->default(false); // Whether the article is pinned to the top of the list
            $table->boolean('is_public')
                ->default(true); // Whether the article is public or private
            $table->boolean('is_archived')
                ->default(false); // Whether the article is archived or not
            $table->boolean('is_draft')
                ->default(false); // Whether the article is a draft or not
            $table->boolean('is_deleted')
                ->default(false); // Whether the article is deleted or not
            $table->boolean('is_active')
                ->default(true); // Whether the article is active or not
            $table->softDeletes(); // Soft delete column

            $table->string('meta_title')->nullable(); // Meta title for SEO
            $table->string('meta_description')->nullable(); // Meta description for SEO
            $table->string('meta_keywords')->nullable(); // Meta keywords for SEO
            $table->string('meta_robots')->nullable(); // Meta robots for SEO
            $table->string('meta_canonical_url')->nullable(); // Canonical URL for SEO
            $table->string('meta_image')->nullable(); // Meta image for social sharing
            $table->string('meta_author')->nullable(); // Meta author for SEO
            $table->string('meta_language')->nullable(); // Meta language for SEO
            $table->string('meta_charset')->default('UTF-8'); // Meta charset for SEO
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('articles');
    }
};
