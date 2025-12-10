<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'sometimes|required|exists:projects,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'due_date' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:todo,in-progress,done',
        ];
    }
}
