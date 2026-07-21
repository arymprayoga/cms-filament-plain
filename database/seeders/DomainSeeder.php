<?php

namespace Database\Seeders;

use App\Models\Domain;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DomainSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Domain::firstOrCreate(['slug' => 'global'], ['name' => 'Global']);
        Domain::firstOrCreate(['slug' => 'regional'], ['name' => 'Regional']);

        Permission::firstOrCreate(['name' => 'domain:global']);
        Permission::firstOrCreate(['name' => 'domain:regional']);
    }
}
