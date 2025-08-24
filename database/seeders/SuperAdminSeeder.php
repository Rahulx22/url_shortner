<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $password = bcrypt('password');
        DB::statement("
            INSERT INTO users (name, email, password, role, company_id, created_at, updated_at)
            VALUES ('Rahul Goyal', 'rahulgoyal@superadmin.com', '{$password}', 'super_admin', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
        ");
    }
}
