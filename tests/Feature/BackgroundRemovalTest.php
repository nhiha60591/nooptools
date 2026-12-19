<?php

use App\Jobs\RemoveImageBackground;
use App\Tools\BackgroundRemovals;
use Illuminate\Http\UploadedFile;
use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

/** Store an upload the way the endpoint does and return its removal id. */
function storedRemoval(): string
{
    return app(BackgroundRemovals::class)->store(UploadedFile::fake()->image('photo.png', 40, 40));
}

it('stores an uploaded image and queues its background removal', function () {
    Storage::fake('local');
    Queue::fake([RemoveImageBackground::class]);

    $response = $this->postJson(route('background-removals.store'), [
        'image' => UploadedFile::fake()->image('photo.jpg', 40, 40),
    ]);

    $id = $response->assertAccepted()->assertJson(['status' => 'pending', 'image_url' => null])->json('id');

    expect(app(BackgroundRemovals::class)->inputPath($id))->toBe("background-removals/{$id}/input.jpg");
    Queue::assertPushed(RemoveImageBackground::class, fn (RemoveImageBackground $job): bool => $job->removalId === $id);
});

it('rejects a file that is not a supported image', function () {
    Storage::fake('local');
    Queue::fake([RemoveImageBackground::class]);

    $this->postJson(route('background-removals.store'), [
        'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
    ])->assertJsonValidationErrors(['image' => 'must be a file of type']);

    Queue::assertNotPushed(RemoveImageBackground::class);
});

it('rejects an image larger than 6000 pixels on a side', function () {
    Storage::fake('local');
    Queue::fake([RemoveImageBackground::class]);

    $this->postJson(route('background-removals.store'), [
        'image' => UploadedFile::fake()->image('huge.png', 6001, 10),
    ])->assertJsonValidationErrors(['image' => 'invalid image dimensions']);
});

it('limits uploads to five a minute per IP', function () {
    Storage::fake('local');
    Queue::fake([RemoveImageBackground::class]);

    foreach (range(1, 5) as $attempt) {
        $this->postJson(route('background-removals.store'), ['image' => UploadedFile::fake()->image('photo.png', 10, 10)])->assertAccepted();
    }

    $this->postJson(route('background-removals.store'), ['image' => UploadedFile::fake()->image('photo.png', 10, 10)])->assertTooManyRequests();
});

it('reports a pending removal without an image url', function () {
    Storage::fake('local');
    $id = storedRemoval();

    $this->getJson(route('background-removals.show', ['removal' => $id]))
        ->assertOk()
        ->assertJson(['status' => 'pending', 'image_url' => null]);

    $this->get(route('background-removals.image', ['removal' => $id]))->assertNotFound();
});

it('serves the transparent png once the removal is done', function () {
    Storage::fake('local');
    $id = storedRemoval();
    Storage::disk('local')->put("background-removals/{$id}/output.png", 'png-bytes');

    $this->getJson(route('background-removals.show', ['removal' => $id]))
        ->assertOk()
        ->assertJson(['status' => 'done', 'image_url' => route('background-removals.image', ['removal' => $id])]);

    $response = $this->get(route('background-removals.image', ['removal' => $id]));

    $response->assertOk()->assertHeader('Content-Type', 'image/png');
    expect($response->streamedContent())->toBe('png-bytes');
});

it('returns 404 for an unknown removal', function () {
    Storage::fake('local');

    $this->getJson(route('background-removals.show', ['removal' => '0b1d6a3e-7c2f-4a8e-9d3b-5f6e7a8b9c0d']))->assertNotFound();
});

it('runs rembg on the upload and publishes the png only once it is complete', function () {
    Storage::fake('local');
    $id = storedRemoval();
    $disk = Storage::disk('local');

    Process::fake(function () use ($disk, $id) {
        $disk->put("background-removals/{$id}/output.partial.png", UploadedFile::fake()->image('cutout.png', 40, 40)->getContent());

        return Process::result();
    });

    RemoveImageBackground::dispatchSync($id);

    Process::assertRan(fn (PendingProcess $process): bool => $process->command === [
        'rembg', 'i', '-m', 'isnet-general-use',
        $disk->path("background-removals/{$id}/input.png"),
        $disk->path("background-removals/{$id}/output.partial.png"),
    ]);
    expect(app(BackgroundRemovals::class)->status($id))->toBe('done')
        ->and($disk->exists("background-removals/{$id}/output.partial.png"))->toBeFalse();
});

it('marks the removal failed when rembg exits cleanly but writes something that is not a png', function () {
    Storage::fake('local');
    $id = storedRemoval();
    $disk = Storage::disk('local');

    Process::fake(function () use ($disk, $id) {
        $disk->put("background-removals/{$id}/output.partial.png", 'not a png');

        return Process::result();
    });

    RemoveImageBackground::dispatchSync($id);

    expect(app(BackgroundRemovals::class)->status($id))->toBe('failed')
        ->and($disk->exists("background-removals/{$id}/output.png"))->toBeFalse();
});

it('marks the removal failed when rembg fails', function () {
    Storage::fake('local');
    $id = storedRemoval();
    Process::fake(['*' => Process::result(errorOutput: 'model not found', exitCode: 1)]);

    RemoveImageBackground::dispatchSync($id);

    $this->getJson(route('background-removals.show', ['removal' => $id]))->assertJson(['status' => 'failed']);
});

it('marks the removal failed instead of leaving it pending when the upload is missing', function () {
    Storage::fake('local');
    Process::fake();
    $id = storedRemoval();
    Storage::disk('local')->delete("background-removals/{$id}/input.png");

    RemoveImageBackground::dispatchSync($id);

    Process::assertNothingRan();
    expect(Storage::disk('local')->exists("background-removals/{$id}/failed"))->toBeTrue();
});

it('prunes removals uploaded more than an hour ago', function () {
    Storage::fake('local');
    $old = storedRemoval();
    $recent = storedRemoval();
    touch(Storage::disk('local')->path("background-removals/{$old}/input.png"), now()->subMinutes(61)->getTimestamp());

    $this->artisan('background-removals:prune')->assertSuccessful();

    expect(Storage::disk('local')->exists("background-removals/{$old}"))->toBeFalse()
        ->and(Storage::disk('local')->exists("background-removals/{$recent}/input.png"))->toBeTrue();
});

it('tells visitors that the background remover processes images on the server', function () {
    $this->get('/en/background-remover')
        ->assertOk()
        ->assertSee('Processed on our server over HTTPS. Your file is deleted within 1 hour.')
        ->assertDontSee('Runs in your browser. Your data is never sent to our servers.');
});
