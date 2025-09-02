<?php

use Filament\Forms\Set;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/*TODO: fjern function exists, det skal ikke krangle med andre potensielle funksjoner */

if (!function_exists('get_builder_entries')) {
    function get_builder_entries($param)
    {
        if (is_array($param)) {
            $entries = collect();
            foreach ($param as $unprocessedEntry) {
                $processedEntry = explode(',', $unprocessedEntry);
                /*TODO: Group entries by model, and use findMany to lower request amount. Look into doing everything in one singular transaction*/
                $entry = $processedEntry[1]::find($processedEntry[0]);

                if ($entry) {
                    $entries->push($entry);
                }
            }

            return $entries;
        } elseif (is_string($param)) {
            /*Reuse the same logic as above, wrap in array and do same */
            $processedEntry = explode(',', $param);
            $entry = $$processedEntry[1]::find($processedEntry[0]);
            if ($entry) {
                return $entry;
            }
        } else {
            return null;
        }
    }
}

/**
 * Unlink a file, which handles symlinks.
 * @see https://github.com/luyadev/luya/blob/master/core/helpers/FileHelper.php
 * @param string $filename The file path to the file to delete.
 * @return boolean Whether the file has been removed or not.
 */
if (!function_exists('unlinkFile')) {
    function unlinkFile($filename)
    {
        // try to force symlinks
        if (is_link($filename)) {
            $sym = @readlink($filename);
            if ($sym) {
                return is_writable($filename) && @unlink($filename);
            }
        }

        // try to use real path
        if (realpath($filename) && realpath($filename) !== $filename) {
            return is_writable($filename) && @unlink(realpath($filename));
        }

        // default unlink
        return is_writable($filename) && @unlink($filename);
    }
}

if (!function_exists('ensure_unique_slug')) {
    function ensure_unique_slug(string $slug, string $model, null|int $id = null): string
    {
        /*TODO: Handle relationships as well, like unique slugs only for variants of a certain component */
        $counter = 1;

        // Normalize the slug to ensure it is in a consistent format
        $slug = Str::slug($slug);

        //check if model is a valid Eloquent model class
        if (!is_subclass_of($model, Model::class)) {
            throw new InvalidArgumentException("The provided model class {$model} is not a valid Eloquent model.");
        }

        // Check if the ID is an integer or null
        if ($id !== null && !is_int($id)) {
            throw new InvalidArgumentException("The provided ID must be an integer or null.");
        }

        // If the slug is empty, return a default slug
        if (empty($slug)) {
            return 'untitled-' . time();
        }

        // Check if the slug already exists in the database and append a counter if it does
        while ($model::where('slug', $slug)->when($id, function ($query) use ($id) {
            return $query->where('id', '!=', $id);
        })->exists()) {
            $slug = "{$slug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
