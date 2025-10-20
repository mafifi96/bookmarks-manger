<?php

namespace App\Http\Repositories;

use App\Jobs\FetchBookmarkTitleJob;
use App\Models\Bookmark;
use App\Models\Tag;
use Illuminate\Support\Facades\Cache;

class BookmarkRepository
{

    public function all($request)
    {
        $bookmarks = Bookmark::with('tags')->
        where('user_id',auth()->user()->id)
        ->when($request->has('title') && $request->title, function ($q) use ($request) {
            $q->where('title', 'LIKE', "%{$request->title}%");
        })
            ->when($request->has('notes') && $request->notes, function ($q) use ($request) {
                $q->where('notes', 'LIKE', "%{$request->notes}%");
            })
            ->when($request->has('tag') && $request->tag, function ($q) use ($request) {
                $q->whereHas('tags', function ($query) use ($request) {
                    $query->where('name', $request->tag);
                });
            })
            ->paginate($request->per_page ?? 10)
            ->withQueryString();

        return $bookmarks;
    }


    public function store($request)
    {
        $bookmark = auth()->user()->bookmarks()->create($request->validated());

        if ($request->has('tags') && is_array($request->tags)) {
            $tags = Tag::firstOrCreateMany($request->tags);

            $bookmark->tags()->sync($tags);
        }

        if(!$bookmark->title)
        {
            FetchBookmarkTitleJob::dispatch($bookmark);
        }

        return $bookmark->load('tags');
    }

    public function update($bookmark, $request)
    {
        $bookmark->update($request->validated());

        if ($request->has('tags') && is_array($request->tags)) {
            $tags = Tag::firstOrCreateMany($request->tags);

            $bookmark->tags()->sync($tags);
        }

        return $bookmark->load('tags');
    }


    public function getByToken($token)
    {

        return Cache::remember('share.' . $token, 60, function () use($token) {

            $bookmark = Bookmark::where("share_token", $token)->firstOrFail();

            return $bookmark->load('tags');
        });
    }
}
