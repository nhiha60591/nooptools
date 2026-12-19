<?php

namespace App\Jobs;

use App\Tools\BackgroundRemovals;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\FailOnTimeout;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Throwable;

/**
 * Cut the subject out of an uploaded image with the rembg CLI and save it as a
 * transparent PNG next to the upload. The timeout stays below the queue's
 * retry_after (90 s), so a slow image is never run twice.
 */
#[Tries(1)]
#[Timeout(85)]
#[FailOnTimeout]
class RemoveImageBackground implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $removalId) {}

    public function handle(BackgroundRemovals $removals): void
    {
        $input = $removals->inputPath($this->removalId);

        if ($input === null) {
            return;
        }

        $result = Process::timeout((int) config('services.rembg.timeout'))->run([
            config('services.rembg.binary'),
            'i',
            '-m',
            config('services.rembg.model'),
            $removals->absolutePath($input),
            $removals->absolutePath($removals->outputPath($this->removalId)),
        ]);

        if ($result->failed() || ! $removals->disk()->exists($removals->outputPath($this->removalId))) {
            Log::warning('rembg could not remove an image background.', ['removal' => $this->removalId, 'error' => $result->errorOutput()]);
            $removals->markFailed($this->removalId);
        }
    }

    /**
     * Let the page stop polling when the job crashes or times out.
     */
    public function failed(?Throwable $exception): void
    {
        app(BackgroundRemovals::class)->markFailed($this->removalId);
    }
}
