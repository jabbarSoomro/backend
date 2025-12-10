<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'due_date' => 'required|date',
            'status' => 'required|in:todo,in-progress,done',
        ];
    }
}
