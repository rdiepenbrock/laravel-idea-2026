<?php

namespace Database\Seeders;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultUser = User::factory()->create([
            'name' => 'R.J. Diepenbrock',
            'email' => 'rjdwebsites@gmail.com',
            'password' => Hash::make('rjdWebs!tes2023'),
            'email_verified_at' => now(),
        ]);

        Idea::factory()
            ->count(5)
            ->for($defaultUser)
            ->create();

        User::factory()
            ->count(5)
            ->hasIdeas(4)
            ->create();
    }
}
