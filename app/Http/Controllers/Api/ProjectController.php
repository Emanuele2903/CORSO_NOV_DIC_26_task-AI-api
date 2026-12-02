<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;

class ProjectController extends Controller
{
    // GET /api/projects
    // Lista dei progetti, serve alla tendina dell'app React.
    public function index()
    {
        return ProjectResource::collection(
            Project::orderBy('name')->get()
        );
    }
}
