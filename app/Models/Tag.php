<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = ['name'];

    public function bookmarks() : BelongsToMany
    {
        return $this->belongsToMany(Bookmark::class);
    }


    public static function firstOrCreateMany($tags)
    {
        $tagsId = [];

        foreach($tags as $tag)
        {
            $tagModel = static::firstOrCreate(['name' => trim($tag)]);

            $tagsId[] = $tagModel->id;
        }

        return $tagsId;
    }
}
