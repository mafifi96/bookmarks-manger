<?php

namespace App\Http\Controllers;

use App\Http\Repositories\BookmarkRepository;
use App\Http\Requests\StoreBookmarkRequest;
use App\Http\Resources\BookmarkResource;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class BookmarkController extends Controller implements HasMiddleware
{

    public function __construct(public BookmarkRepository $bookmarkRepository)
    {

    }

     public static function middleware(): array
    {
        return [
            new Middleware('throttle.store', only: ['store']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bookmarks = $this->bookmarkRepository->all($request);
        return $bookmarks;

        return response()->json(BookmarkResource::collection($bookmarks));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookmarkRequest $request)
    {
        $bookmark = $this->bookmarkRepository->store($request);

        return response()->json(new BookmarkResource($bookmark));
    }

    /**
     * Display the specified resource.
     */
    public function show(Bookmark $bookmark)
    {
        Gate::authorize('view',$bookmark);

        return response()->json(new BookmarkResource($bookmark));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bookmark $bookmark)
    {
        Gate::authorize('update',$bookmark);

        $bookmark = $this->bookmarkRepository->update($bookmark,$request);

        return response()->json(new BookmarkResource($bookmark));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bookmark $bookmark)
    {
        Gate::authorize('delete',$bookmark);

        $bookmark->delete();

        return response()->noContent();
    }

    public function shareToken(Bookmark $bookmark)
    {
        if(!$bookmark->share_token)
        {
            $bookmark->update(['share_token' => $bookmark->generateShareToken()]);
        }

        return response()->json(['share_token'=>$bookmark->share_token]);
    }


    public function sharedBookmark($token)
    {
        $bookmark = $this->bookmarkRepository->getByToken($token);

        return response()->json(new BookmarkResource($bookmark));
    }


}
