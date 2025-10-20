<?php

use App\Http\Controllers\BookmarkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group( function () {
    Route::apiResource('bookmarks',BookmarkController::class);
    Route::post('bookmarks/{bookmark}/share',[BookmarkController::class , 'shareToken']);
});

Route::get("share/{token}", [BookmarkController::class , 'sharedBookmark']);


require __DIR__.'/auth.php';
