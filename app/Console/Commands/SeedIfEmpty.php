<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SeedIfEmpty extends Command
{
    protected $signature = 'stms:seed-if-empty';

    protected $description = 'Seed the database only when no users exist yet';

    public function handle(): int
    {
        if (User::withTrashed()->exists()) {
            $this->info('Database already contains users; skipping seed.');
            return self::SUCCESS;
        }

        $this->info('Empty database detected; running initial seed...');
        $this->call('db:seed', ['--force' => true]);

        return self::SUCCESS;
    }
}
