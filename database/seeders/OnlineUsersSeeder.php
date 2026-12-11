<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OnlineUsersSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Stockify',
                'email' => 'admin@stockify.test',
                'password' => 'Admin123!',
                'role' => 'admin',
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@stockify.com',
                'password' => 'Manager123!',
                'role' => 'manager',
            ],
            [
                'name' => 'Staff',
                'email' => 'staff@stockify.id',
                'password' => 'Staff123!',
                'role' => 'staff',
            ],
            [
                'name' => 'Server',
                'email' => 'server@stockify',
                'password' => 'Server123!',
                'role' => 'server',
            ],
        ];

        foreach ($accounts as $account) {
            $exists = DB::table('users')
                ->where('email', $account['email'])
                ->exists();

            $data = [
                'name' => $account['name'],
                'password' => Hash::make($account['password']),
                'role' => $account['role'],
                'updated_at' => now(),
            ];

            if ($exists) {
                DB::table('users')
                    ->where('email', $account['email'])
                    ->update($data);
            } else {
                DB::table('users')->insert(array_merge($data, [
                    'email' => $account['email'],
                    'created_at' => now(),
                ]));
            }
        }
    }
}