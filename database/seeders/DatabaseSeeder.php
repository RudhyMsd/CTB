<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'super@tarakanbarat.go.id',
            'password' => 'password',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Admin Konten',
            'email' => 'admin@tarakanbarat.go.id',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'User Penulis',
            'email' => 'user@tarakanbarat.go.id',
            'password' => 'password',
            'role' => User::ROLE_USER,
        ]);

        $this->call(ContentSeeder::class);
    }
}
