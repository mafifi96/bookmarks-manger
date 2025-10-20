<?php

namespace App\Jobs;

use App\Models\Bookmark;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Throwable;

class FetchBookmarkTitleJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Bookmark $bookmark)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = Http::get($this->bookmark->url)['title'];

        $this->bookmark->update(['title' => $response]);


    }

    public function failed(?Throwable $exception): void
    {
        // Send user notification of failure, etc...
    }
}
