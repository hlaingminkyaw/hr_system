<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions (matching sidebar @can checks)
        $permissions = [
            'view dashboard',
            'view daily attendance',
            'sync attendance',
            'view attendance report',
            'view overtime report',
            'view punishment report',
            'overtime calculation',
            'view employee leave',
            'view employee absence',
            'view employee punish',
            'view shift replacement',
            'view manual overtime',
            'assign_department_view',
            'assign_position_view',
            'assign_default_salary_view',
            'employee_shift_view',
            'employee_information_view',
            'user_view',
            'office_view',
            'department_view',
            'position_view',
            'education_view',
            'punishment_view',
            'leave_type_view',
            'shift_view',
            'adjustment_view',
            'public_holiday_view',
        ];

        // Create permissions
       // Create permissions
       foreach ($permissions as $permission) {
        Permission::firstOrCreate([
            'name' => $permission,
            'guard_name' => 'web',
        ]);
    }
        // Create roles
          // Use firstOrCreate to avoid duplicates
          $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
          $userRole = Role::firstOrCreate(['name' => 'User', 'guard_name' => 'web']);
  
          // Assign permissions to roles using permission names
          $adminRole->syncPermissions($permissions);
        // Assign limited permissions to User (you can adjust this)
        $userRole->syncPermissions([
            'view dashboard',
            'view daily attendance',
            'view attendance report',
        ]);
    }
}
