<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Seed the single admin account with a runtime-generated strong password.
     */
    public function run(): void
    {
        $password = Str::password(20);

        $user = User::updateOrCreate(
            ['email' => 'admin@aqurlast24.test'],
            [
                'name' => 'Kang',
                'password' => $password,
            ]
        );

        $user->forceFill(['email_verified_at' => now()])->save();

        if ($this->command) {
            $this->command->warn("Admin seeded -> email: {$user->email} | password: {$password}");
        }
    }
}

