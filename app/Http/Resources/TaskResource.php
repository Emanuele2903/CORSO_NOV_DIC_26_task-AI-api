<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'title'    => $this->title,
            'notes'    => $this->notes,
            'done'     => $this->done,
            'due_date' => $this->due_date?->toDateString(),
            // whenLoaded: il progetto e i tag compaiono nel JSON solo se li ho
            // caricati con with()/load(). Così non parte una query a sorpresa.
            'project'  => new ProjectResource($this->whenLoaded('project')),
            'tags'     => TagResource::collection($this->whenLoaded('tags')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
