<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database in foreign-key dependency order.
     */
    public function run(): void
    {
        $this->call([
            HatSeeder::class,
            UserSeeder::class,
            CourseAndLessonSeeder::class,
            QuizSeeder::class,
        ]);
    }
}
