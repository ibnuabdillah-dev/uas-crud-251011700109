<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nakulapadel.com'],
            [
                'name' => 'Syaiful Bahri Ibnu Abdillah',
                'password' => 'admin123',
            ]
        );
        $this->call([
            ProjectSeeder::class,
        ]);
    }
}