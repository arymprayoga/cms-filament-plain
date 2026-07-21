<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * The resource permissions for the application.
     *
     * Each permission grants full CRUD access to its corresponding Filament resource.
     */
    protected array $resourcePermissions = [
        'article',
        'business_application',
        'category',
        'contact',
        'email_setting',
        'hero_slide',
        'home_section',
        'how_to_guide',
        'kol',
        'kol_application',
        'milestone',
        'partner_news',
        'product',
        'promotion_banner',
        'social_media',
        'tutorial',
        'user',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create resource permissions
        foreach ($this->resourcePermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign all resource permissions to admin
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions($this->resourcePermissions);

        Role::firstOrCreate(['name' => 'user']);
    }
}
