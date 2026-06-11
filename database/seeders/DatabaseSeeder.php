<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::insert(
            'insert into users (name, email, email_verified_at, password, role, created_at, updated_at) values (?, ?, ?, ?, ?, ?, ?)',
            [
                'Super Admin',
                'superadmin@example.com',
                now(),
                Hash::make('password'),
                'super_admin',
                now(),
                now(),
            ]
        );
    }
}
