<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Component;
use App\Models\ComponentVariant;
use App\Models\Course\Course;
use App\Models\User;
use Illuminate\Console\Command;

class EnsureModelHealth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ensure-model-health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //ensure slugs are unique

        $models = [
            Course::class,
            User::class,
            Article::class,
            Component::class,
            ComponentVariant::class
            // Add other models as needed
        ];

        foreach ($models as $model) {
            $this->info("Ensuring health for model: {$model}");
            $model::all()->each(function ($item) use ($model) {
                $item->slug = $item->slug ? ensure_unique_slug($item->slug, $model) :
                    ensure_unique_slug(strtolower($item->name) . '-' . $item->id, $model);
                $item->save();
                $this->info("Updated slug for {$model} with ID {$item->id} to {$item->slug}");
            });
        }

        $this->info('Model health ensured successfully.');
    }
}
