<?php

namespace App\Tools;

use DateTimeInterface;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Files of the background remover: each upload gets a private folder named by
 * an unguessable UUID, holding the input image, then the cut-out PNG or a
 * "failed" marker. Folders are pruned an hour after upload.
 */
class BackgroundRemovals
{
    private const DIRECTORY = 'background-removals';

    /**
     * Store an uploaded image and return the id of its removal.
     */
    public function store(UploadedFile $image): string
    {
        $id = (string) Str::uuid();

        $this->disk()->putFileAs($this->directory($id), $image, 'input.'.$image->extension());

        return $id;
    }

    /**
     * "pending", "done" or "failed", or null when the id is unknown or pruned.
     *
     * @return 'pending'|'done'|'failed'|null
     */
    public function status(string $id): ?string
    {
        return match (true) {
            $this->disk()->exists($this->outputPath($id)) => 'done',
            $this->disk()->exists($this->directory($id).'/failed') => 'failed',
            $this->inputPath($id) !== null => 'pending',
            default => null,
        };
    }

    /**
     * Path of the uploaded image on the disk, or null when it is gone.
     */
    public function inputPath(string $id): ?string
    {
        return collect($this->disk()->files($this->directory($id)))
            ->first(fn (string $path): bool => str_starts_with(basename($path), 'input.'));
    }

    public function outputPath(string $id): string
    {
        return $this->directory($id).'/output.png';
    }

    /**
     * Where rembg writes before the job moves the finished file to the output path.
     */
    public function partialOutputPath(string $id): string
    {
        return $this->directory($id).'/output.partial.png';
    }

    public function markFailed(string $id): void
    {
        $this->disk()->put($this->directory($id).'/failed', '');
    }

    /**
     * Absolute path of a file on the disk, for the rembg process.
     */
    public function absolutePath(string $path): string
    {
        return $this->disk()->path($path);
    }

    /**
     * Delete every removal uploaded before the cutoff and return how many were deleted.
     */
    public function pruneOlderThan(DateTimeInterface $cutoff): int
    {
        $deleted = 0;

        foreach ($this->disk()->directories(self::DIRECTORY) as $directory) {
            $files = $this->disk()->files($directory);
            $uploadedAt = $files === [] ? 0 : min(array_map($this->disk()->lastModified(...), $files));

            if ($uploadedAt < $cutoff->getTimestamp()) {
                $this->disk()->deleteDirectory($directory);
                $deleted++;
            }
        }

        return $deleted;
    }

    public function disk(): FilesystemAdapter
    {
        return Storage::disk('local');
    }

    private function directory(string $id): string
    {
        return self::DIRECTORY.'/'.$id;
    }
}
