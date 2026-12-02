<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class TagController extends Controller
{
    // GET /api/tags
    // Lista dei tag, serve al select multiplo dell'app React.
    public function index()
    {
        return TagResource::collection(
            Tag::orderBy('name')->get()
        );
    }
}
