<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin1234',
                'role' => 'Admin'

            ],
            [
                'name' => 'user1',
                'email' => 'user1@gmail.com',
                'password' => 'user1',
                'role' => 'User'

            ],
            [
                'name' => 'user2',
                'email' => 'user2@gmail.com',
                'password' => 'user2',
                'role' => 'User'

            ],
            [
                'name' => 'user3',
                'email' => 'user3@gmail.com',
                'password' => 'user3',
                'role' => 'User'

            ]
        ];
        
        // foreach ($users as $userData) {
        //     DB::table('users')->insert([
        //         'name' => $userData['name'],
        //         'email' => $userData['email'],
        //         'password' => Hash::make($userData['password'])
        //     ]);
            
        // }
        foreach ($users as $userData) {
            $user = \App\Models\User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password'])
                ]
            );
    
            // Assign role
            $user->assignRole($userData['role']);
        }
        
    }
}
