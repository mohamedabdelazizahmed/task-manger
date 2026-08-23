<?php

namespace App\Http\Requests\Task;

use App\Http\Requests\ApiRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['sometimes', 'nullable', Rule::in(['low', 'medium', 'high'])],
            'status' => ['sometimes', 'nullable', Rule::in(['todo', 'in_progress', 'done'])],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
