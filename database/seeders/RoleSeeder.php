<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء الصلاحيات
        $permissions = [
            // Users
            'manage users',
            // Products
            'manage products',
            'view products',
            // Stock
            'manage stock',
            'view stock',
            // Clients
            'manage clients',
            'view clients',
            // Orders
            'manage orders',
            'view orders',
            // Invoices
            'manage invoices',
            'view invoices',
            // Reports
            'view reports',
            // Audit
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // إنشاء الأدوار وتعيين الصلاحيات

        // Admin — كل الصلاحيات
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Responsable commercial
        $commercial = Role::firstOrCreate(['name' => 'commercial']);
        $commercial->givePermissionTo([
            'view products',
            'manage clients',
            'view clients',
            'manage orders',
            'view orders',
            'manage invoices',
            'view invoices',
            'view reports',
        ]);

        // Gestionnaire de stock
        $stock = Role::firstOrCreate(['name' => 'stock']);
        $stock->givePermissionTo([
            'manage products',
            'view products',
            'manage stock',
            'view stock',
        ]);

        // Personnel administratif
        $admin_personnel = Role::firstOrCreate(['name' => 'personnel']);
        $admin_personnel->givePermissionTo([
            'view products',
            'view clients',
            'view orders',
            'view invoices',
            'view reports',
        ]);
    }
}