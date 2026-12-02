<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks
    // Solo i task dell'utente autenticato, con ricerca, filtro per progetto,
    // ordinamento e paginazione.
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()
            ->with(['project', 'tags'])            // eager loading: niente N+1
            ->search($request->query('q'))         // scope del model
            ->when($request->query('project_id'), function ($query, $projectId) {
                $query->where('project_id', $projectId);
            })
            ->when($request->filled('terminati'), function ($query) use ($request) {
                $query->where('done', $request->boolean('terminati'));
            })
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();                   // tiene q e project_id nei link

        return TaskResource::collection($tasks);
    }

    // POST /api/tasks
    public function store(TaskRequest $request)
    {
        $data = $request->validated();

        // create() usa i $fillable. user_id NON è fillable: lo mette la relazione
        // tasks() dell'utente, non il client.
        $task = $request->user()->tasks()->create($data);

        // Tag della relazione N-N (array di id, può mancare).
        $task->tags()->sync($data['tag_ids'] ?? []);

        $task->load(['project', 'tags']);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/tasks/{task}
    public function show(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);

        $task->load(['project', 'tags']);

        return new TaskResource($task);
    }

    // PUT/PATCH /api/tasks/{task}
    public function update(TaskRequest $request, Task $task)
    {
        $this->authorizeOwner($request, $task);

        $task->update($request->validated());

        // Se il client manda tag_ids, aggiorno la relazione. Se non la manda
        // affatto, lascio i tag come stanno.
        if ($request->has('tag_ids')) {
            $task->tags()->sync($request->validated()['tag_ids'] ?? []);
        }

        $task->load(['project', 'tags']);

        return new TaskResource($task);
    }

    // DELETE /api/tasks/{task}
    public function destroy(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);

        $task->delete();

        // 204 No Content: cancellato, niente da restituire.
        return response()->noContent();
    }

    // Il route model binding trova il task per id SENZA guardare il proprietario.
    // Qui blocco con 403 se il task non è dell'utente autenticato.
    private function authorizeOwner(Request $request, Task $task): void
    {
        abort_if(
            (int) $task->user_id !== (int) $request->user()->id,
            403,
            'Questo task non è tuo.'
        );
    }
}
