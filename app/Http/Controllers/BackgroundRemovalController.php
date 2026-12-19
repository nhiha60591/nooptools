<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBackgroundRemovalRequest;
use App\Jobs\RemoveImageBackground;
use App\Tools\BackgroundRemovals;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Server side of the background remover tool: the page uploads an image, polls
 * its status, then fetches the transparent PNG.
 */
class BackgroundRemovalController extends Controller
{
    public function __construct(private BackgroundRemovals $removals) {}

    public function store(StoreBackgroundRemovalRequest $request): JsonResponse
    {
        $id = $this->removals->store($request->file('image'));

        RemoveImageBackground::dispatch($id);

        return response()->json($this->payload($id, 'pending'), 202);
    }

    public function show(string $removal): JsonResponse
    {
        $status = $this->removals->status($removal);

        abort_if($status === null, 404);

        return response()->json($this->payload($removal, $status));
    }

    public function image(string $removal): StreamedResponse
    {
        abort_unless($this->removals->status($removal) === 'done', 404);

        return $this->removals->disk()->response($this->removals->outputPath($removal), 'background-removed.png', [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * @return array{id: string, status: string, status_url: string, image_url: string|null}
     */
    private function payload(string $id, string $status): array
    {
        return [
            'id' => $id,
            'status' => $status,
            'status_url' => route('background-removals.show', ['removal' => $id]),
            'image_url' => $status === 'done' ? route('background-removals.image', ['removal' => $id]) : null,
        ];
    }
}
