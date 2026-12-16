<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeds one local development account per role, all with the password "password".
 * Safe to run repeatedly; existing accounts are updated rather than duplicated.
 */
class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Yummy Admin', 'email' => 'admin@yummy.test', 'role' => UserRole::Admin],
            ['name' => 'Yummy Editor', 'email' => 'editor@yummy.test', 'role' => UserRole::Editor],
            ['name' => 'Yummy Reader', 'email' => 'reader@yummy.test', 'role' => UserRole::Reader],
        ];

        foreach ($accounts as $account) {
            User::firstOrNew(['email' => $account['email']])
                ->forceFill([
                    'name' => $account['name'],
                    'password' => 'password',
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ])
                ->save();
        }
    }
}
