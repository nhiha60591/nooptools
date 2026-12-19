<?php

namespace App\Console\Commands;

use App\Tools\BackgroundRemovals;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('background-removals:prune {--minutes=60 : Delete removals uploaded more than this many minutes ago}')]
#[Description('Delete background remover uploads and results older than an hour')]
class PruneBackgroundRemovals extends Command
{
    public function handle(BackgroundRemovals $removals): int
    {
        $deleted = $removals->pruneOlderThan(now()->subMinutes((int) $this->option('minutes')));

        $this->components->info("Deleted {$deleted} background removals.");

        return self::SUCCESS;
    }
}
