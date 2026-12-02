<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Valori di default: nel seeder li sovrascriviamo con utente e
            // progetto reali, ma così la factory funziona anche da sola.
            'user_id' => User::factory(),
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'notes' => fake()->boolean(60) ? fake()->paragraph() : null,
            'done' => fake()->boolean(30),
            'due_date' => fake()->boolean(70)
                ? fake()->dateTimeBetween('-5 days', '+30 days')->format('Y-m-d')
                : null,
        ];
    }
}
