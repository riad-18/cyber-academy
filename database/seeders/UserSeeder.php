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
        $adminPassword = (string) env('SEED_ADMIN_PASSWORD', 'admin123');
        $demoPassword = (string) env('SEED_DEMO_PASSWORD', 'password');

        $this->seedAccount('Cyber Academy Admin', 'admin@gmail.com', 'admin@gmail.com', 'admin', $hatIds['red'] ?? null, $adminPassword);

        $students = [
            ['name' => 'Lina Haddad', 'username' => null, 'email' => 'lina@example.com', 'hat' => 'blue'],
            ['name' => 'Yacine Benali', 'username' => null, 'email' => 'yacine@example.com', 'hat' => 'white'],
            ['name' => 'Omar Khaled', 'username' => null, 'email' => 'omar@example.com', 'hat' => 'red'],
            ['name' => 'Sara Ahmed', 'username' => null, 'email' => 'sara@example.com', 'hat' => 'red'],
        ];

        foreach ($students as $student) {
            $this->seedAccount($student['name'], $student['username'], $student['email'], 'student', $hatIds[$student['hat']] ?? null, $demoPassword);
        }
    }

    private function seedAccount(string $name, ?string $username, string $email, string $role, ?string $hatId, string $password): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'preferred_hat_id' => $hatId,
            'email_verified_at' => now(),
            'deleted_at' => null,
        ])->save();
    }
}
