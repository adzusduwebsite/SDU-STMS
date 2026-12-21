<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sduOfficeId = DB::table('offices')->where('code', 'SDU')->value('id');
        $now = now();

        $exists = DB::table('users')->where('email', 'superadmin@adzusdu.local')->exists();

        if ($exists) {
            DB::table('users')->where('email', 'superadmin@adzusdu.local')->update([
                'role' => 'super_admin',
                'status' => 'active',
                'deleted_at' => null,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('users')->insert([
                'office_id' => $sduOfficeId,
                'name' => 'Super Admin',
                'email' => 'superadmin@adzusdu.local',
                'password' => '$2y$12$tM5zQDyWtEq.tyadLg.OpeCyTt863ZAK7meLuYecx1ge/FyOerOuS',
                'role' => 'super_admin',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'superadmin@adzusdu.local')->delete();
    }
};
