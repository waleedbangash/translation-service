<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create 10 users with emails
        if (User::count() == 2) {
            $this->command->info('Users already seeded. Skipping user seeding.');
            return;
        } else {
            $data = [
                [
                    'name' => 'User',
                    'email' => 'user@example.com',
                    'password' => Hash::make('password321'),
                ],
                [
                    'name' => 'User1',
                    'email' => 'user1@example.com',
                    'password' => Hash::make('password321'),
                ]
            ];
            foreach ($data as $user) {
                if (!User::where('email', $user['email'])->exists()) {
                    User::create($user);
                }
            }
            $this->command->info('Seeded users.');
        }
    }
}
