<?php

namespace Database\Seeders;

use App\Models\Hat;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts are strictly for local development and automated tests.
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $hatIds = Hat::pluck('id', 'slug');
        $adminPassword = (string) env('SEED_ADMIN_PASSWORD', 'password');
        $demoPassword = (string) env('SEED_DEMO_PASSWORD', 'password');

        $this->seedAccount('Cyber Academy Admin', 'admin@cyber-academy.local', 'admin', $hatIds['red'] ?? null, $adminPassword);

        $students = [
            ['name' => 'Lina Haddad', 'email' => 'lina@example.com', 'hat' => 'blue'],
            ['name' => 'Yacine Benali', 'email' => 'yacine@example.com', 'hat' => 'white'],
            ['name' => 'Omar Khaled', 'email' => 'omar@example.com', 'hat' => 'red'],
            ['name' => 'Sara Ahmed', 'email' => 'sara@example.com', 'hat' => 'red'],
        ];

        foreach ($students as $student) {
            $this->seedAccount($student['name'], $student['email'], 'student', $hatIds[$student['hat']] ?? null, $demoPassword);
        }
    }

    private function seedAccount(string $name, string $email, string $role, ?string $hatId, string $password): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $name,
            'password' => $password,
            'role' => $role,
            'preferred_hat_id' => $hatId,
            'email_verified_at' => now(),
            'deleted_at' => null,
        ])->save();
    }
}
