<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Utente demo: con questo fai login dall'app React.
        $demo = User::factory()->create([
            'name' => 'Demo',
            'email' => 'demo@example.com',
            'password' => 'password',   // il cast 'hashed' nel model la hasha da sola
        ]);

        // Un secondo utente, serve a dimostrare che l'API mostra solo i task
        // del proprietario: con questo login NON vedi i task di demo.
        $prova = User::factory()->create([
            'name' => 'Prova',
            'email' => 'prova@example.com',
            'password' => 'password',
        ]);

        // Progetti (lista di riferimento, come i generi del vecchio corso).
        $projects = collect(['Lavoro', 'Casa', 'Studio', 'Personale'])
            ->map(fn ($name) => Project::create(['name' => $name]));

        // Tag (relazione N-N).
        $tags = collect(['urgente', 'facile', 'riunione', 'bug', 'idea', 'spesa'])
            ->map(fn ($name) => Tag::create(['name' => $name]));

        // 15 task per l'utente demo, con progetto a caso e 1-3 tag a caso.
        Task::factory(15)
            ->recycle($projects)          // riusa i progetti già creati
            ->for($demo)                  // tutti di proprietà di demo
            ->create()
            ->each(function (Task $task) use ($tags) {
                $task->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')->all()
                );
            });

        // 5 task per l'utente prova (così vedi la separazione per proprietario).
        Task::factory(5)
            ->recycle($projects)
            ->for($prova)
            ->create()
            ->each(function (Task $task) use ($tags) {
                $task->tags()->attach(
                    $tags->random(rand(1, 2))->pluck('id')->all()
                );
            });
    }
}
