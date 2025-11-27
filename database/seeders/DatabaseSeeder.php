<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Carbon\Carbon;
use App\Models\EmployeeInfo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([

            LeaveType::class,
            EducationSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,  


            
        ]);

    }
}
