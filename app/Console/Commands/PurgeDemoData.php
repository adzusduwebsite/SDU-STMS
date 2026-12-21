<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeDemoData extends Command
{
    protected $signature = 'stms:purge-demo-data {--force : Skip confirmation}';

    protected $description = 'Remove all demo/training/account data for actual turnover, keeping offices, catalogs, and the super admin account';

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('This will delete all users (except super admin) and all training/assignment/partner/notification/history records. Continue?')) {
            $this->warn('Cancelled.');

            return self::SUCCESS;
        }

        DB::transaction(function () {
            DB::table('certificates')->delete();
            DB::table('training_evaluations')->delete();
            DB::table('assignment_competencies')->delete();
            DB::table('assignment_assignees')->delete();
            DB::table('assignments')->delete();
            DB::table('training_record_tags')->delete();
            DB::table('training_record_roles')->delete();
            DB::table('training_records')->delete();
            DB::table('partner_agreements')->delete();
            DB::table('partner_contributions')->delete();
            DB::table('partner_institutions')->delete();
            DB::table('notifications')->delete();
            DB::table('action_history')->delete();
            DB::table('users')->where('role', '!=', User::ROLE_SUPER_ADMIN)->delete();
        });

        $this->info('Demo/turnover data removed. Offices, categories, and the super admin account were kept.');

        return self::SUCCESS;
    }
}
