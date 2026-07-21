<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use DB transaction to avoid issues with existing data
        DB::transaction(function (): void {
            $admin = User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Admin User',
                    'password' => bcrypt('password'),
                ]
            );

            $admin->assignRole('admin');
            $admin->givePermissionTo(['domain:global', 'domain:regional']);
        });
    }
}
