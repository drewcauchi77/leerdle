<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $exerciseDates = [now()->subDays(2), now()->subDay(), now()];

        foreach ($exerciseDates as $exerciseDate) {
            Exercise::factory()
                ->has(Question::factory(10))
                ->create([
                    'available_at' => $exerciseDate,
                ]);
        }
    }
}
