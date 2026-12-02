<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    // Chi è autenticato può inviare. Il controllo "sei TU il proprietario?"
    // lo fa il controller (abort 403), non qui.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'     => ['required', 'string', 'max:200'],
            'notes'     => ['nullable', 'string'],
            'done'      => ['sometimes', 'boolean'],
            'due_date'  => ['nullable', 'date'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'tag_ids'   => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Il titolo è obbligatorio.',
            'title.max'      => 'Il titolo non può superare i 200 caratteri.',
            'due_date.date'  => 'La scadenza non è una data valida.',
            'project_id.exists' => 'Il progetto selezionato non esiste.',
            'tag_ids.*.exists'  => 'Uno dei tag selezionati non esiste.',
        ];
    }
}
