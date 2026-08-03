<?php

namespace Database\Seeders;

use App\Models\AdminRole;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'Manage Products', 'slug' => 'manage_products', 'group' => 'Catalog'],
            ['name' => 'Manage Categories', 'slug' => 'manage_categories', 'group' => 'Catalog'],
            ['name' => 'Manage Brands', 'slug' => 'manage_brands', 'group' => 'Catalog'],
            ['name' => 'Manage Tags', 'slug' => 'manage_tags', 'group' => 'Catalog'],
            ['name' => 'Manage Orders', 'slug' => 'manage_orders', 'group' => 'Sales'],
            ['name' => 'Manage Coupons', 'slug' => 'manage_coupons', 'group' => 'Sales'],
            ['name' => 'Manage Customers', 'slug' => 'manage_customers', 'group' => 'Sales'],
            ['name' => 'Manage Reviews', 'slug' => 'manage_reviews', 'group' => 'Sales'],
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'group' => 'General'],
            ['name' => 'Manage Settings', 'slug' => 'manage_settings', 'group' => 'System'],
            ['name' => 'Manage Admin Users', 'slug' => 'manage_admins', 'group' => 'System'],
            ['name' => 'Manage Roles', 'slug' => 'manage_roles', 'group' => 'System'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }

        // Super Admin role - sob permission pabe automatically (model e hasPermission() override kora ache)
        $superAdmin = AdminRole::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);
        $superAdmin->permissions()->sync(Permission::all()->pluck('id'));

        // Manager role - sales + catalog, kintu system settings na
        $manager = AdminRole::firstOrCreate(['slug' => 'manager'], ['name' => 'Manager']);
        $managerPerms = Permission::whereIn('group', ['Catalog', 'Sales', 'General'])->pluck('id');
        $manager->permissions()->sync($managerPerms);

        // Staff role - sudhu order o review dekhbe/manage korbe
        $staff = AdminRole::firstOrCreate(['slug' => 'staff'], ['name' => 'Staff']);
        $staffPerms = Permission::whereIn('slug', ['view_dashboard', 'manage_orders', 'manage_reviews'])->pluck('id');
        $staff->permissions()->sync($staffPerms);

        // Existing admin user(ra) ke Super Admin banaiye dicchi
        User::where('role', 'admin')->update(['admin_role_id' => $superAdmin->id]);
    }
}
