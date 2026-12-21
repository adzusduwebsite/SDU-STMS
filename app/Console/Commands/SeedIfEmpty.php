<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\CoreSeeder;
use Illuminate\Console\Command;

class SeedIfEmpty extends Command
{
    protected $signature = 'stms:seed-if-empty';

    protected $description = 'Seed the database only when no regular users exist yet';

    public function handle(): int
    {
        $hasRegularUsers = User::withTrashed()
            ->where('role', '!=', User::ROLE_SUPER_ADMIN)
            ->exists();

        if ($hasRegularUsers) {
            $this->info('Database already contains users; skipping seed.');

            return self::SUCCESS;
        }

        if (config('stms.seed_demo_data', true)) {
            $this->info('Empty database detected; running initial demo seed...');
            $this->call('db:seed', ['--force' => true]);
        } else {
            $this->info('Empty database detected; seeding core offices and catalogs only...');
            $this->call('db:seed', ['--class' => CoreSeeder::class, '--force' => true]);
        }

        return self::SUCCESS;
    }
}
