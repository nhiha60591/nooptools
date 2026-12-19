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

    /** The first eight bytes of every PNG file. */
    private const PNG_SIGNATURE = "\x89PNG\r\n\x1a\n";

    public function __construct(public string $removalId) {}

    public function handle(BackgroundRemovals $removals): void
    {
        $input = $removals->inputPath($this->removalId);

        if ($input === null) {
            Log::warning('Background removal upload is missing; it was pruned or is not readable by the queue worker.', ['removal' => $this->removalId]);
            $removals->markFailed($this->removalId);

            return;
        }

        // rembg writes to a temporary file that only becomes output.png once it is a complete PNG,
        // so the status endpoint can never report "done" for a half-written or broken file.
        $partial = $removals->partialOutputPath($this->removalId);

        $result = Process::timeout((int) config('services.rembg.timeout'))->run([
            config('services.rembg.binary'),
            'i',
            '-m',
            config('services.rembg.model'),
            $removals->absolutePath($input),
            $removals->absolutePath($partial),
        ]);

        $disk = $removals->disk();

        if ($result->failed() || ! $disk->exists($partial) || ! str_starts_with((string) $disk->get($partial), self::PNG_SIGNATURE)) {
            Log::warning('rembg could not remove an image background.', [
                'removal' => $this->removalId,
                'exit_code' => $result->exitCode(),
                'error' => $result->errorOutput(),
            ]);
            $disk->delete($partial);
            $removals->markFailed($this->removalId);

            return;
        }

        $disk->move($partial, $removals->outputPath($this->removalId));
    }

    /**
     * Let the page stop polling when the job crashes or times out.
     */
    public function failed(?Throwable $exception): void
    {
        app(BackgroundRemovals::class)->markFailed($this->removalId);
    }
}
