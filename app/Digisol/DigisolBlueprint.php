<?php

namespace App\Digisol;

use App\Enums\StatusEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint as BaseBlueprint;

class DigisolBlueprint extends BaseBlueprint
{
    /**
     * Add automatic creation and update timestamps to the table.
     *
     * @param  int  $precision
     */

    /*Add orderable fields
     * @return void
     * 
     * */

    public function base()
    {
        $this->id();
        $this->string('name')->nullable();
    }

    /*Add orderable fields
     * @return void
     * 
     * */

    public function orderable()
    {
        $this->integer('sort_order')->nullable();
    }

    /*Add editable fields
        *
        * @return void
        */
    public function editable()
    {
        /*Add is editable field, to enable different forms and fields*/
        $this->boolean('is_editable')->default(true);

        /*Add timesensitive editing fields */
        $this->timestamp('edit_from')->nullable();
        $this->timestamp('edit_to')->nullable();

        /*Add edited at field, to track when the record was last edited */
        $this->timestamp('edited_at')->nullable();

        /*User relationship who created or edited the record */
        $this->string('created_by_id')->nullable();
        $this->string('edited_by_id')->nullable();

        /*Add a field to track permissions and roles which can edit the record */
        $this->json('editable_by')->nullable();
    }
    /*
     * Add draftable fields to the table.
     *
     * @return void
     */
    public function draftable()
    {
        /*Add is draftable field, to enable different forms and fields*/
        $this->boolean('is_draftable')->default(true);
        /*Add future draft fields */
        /*TODO: Add auto publishing based on publish_at field*/
        $this->timestamp('publish_at')->nullable();



        $this->timestamp('drafted_at')->nullable();
        $this->boolean('is_published')->default(false);
        $this->boolean('is_archived')->default(false);
        $this->timestamp('archived_at')->nullable();

        $this->timestamp('published_at')->nullable();

        /*User relationship who published, drafted or archived the record */
        $this->string('archived_by_id')->nullable();
        $this->string('drafted_by_id')->nullable();
        $this->string('published_by_id')->nullable();
    }

    /* * Add revision fields to the table.
     *
     * @return void
     */
    public function revisions(): void
    {
        $this->boolean('is_revisionable')->default(true);
        $this->string('revision_id')->nullable();
        $this->string('revised_by_id')->nullable();
        $this->json('revision_data')->nullable();
        $this->boolean('has_revisions')->default(false);
        $this->timestamp('revised_at')->nullable();
    }

    /* * Add SEO fields to the table.
     *
     * @return void
     */
    public function seo()
    {
        $this->boolean('is_seoable')->default(true);
        $this->string('seo_title')->nullable();
        $this->string('seo_description')->nullable();
        $this->json('seo_keywords')->nullable();
        $this->string('seo_image')->nullable();
        $this->boolean('seo_noindex')->default(false);
        $this->boolean('seo_nofollow')->default(false);
    }

    /* * Add sluggable fields to the table.
     *
     * @return void
     */
    public function sluggable()
    {
        /*Add slug field, to enable different forms and fields*/
        $this->string('slug')->unique()->nullable();
        /*Add slug status field, to track the status of the slug */
        $this->string('slug_status')->default(StatusEnum::Active);
    }

    /* Add view count fields 
        *
        * @return void
        */
    public function countableViews()
    {
        /*Add view count field, to track the number of views */
        $this->unsignedInteger('view_count')->default(0);
        /*Add last viewed at field, to track when the record was last viewed */
        $this->timestamp('last_viewed_at')->nullable();
        /*User relationship who last viewed the record */
        $this->string('last_viewed_by_id')->nullable();
    }
}
