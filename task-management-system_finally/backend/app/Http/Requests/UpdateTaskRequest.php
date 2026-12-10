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
            'title' => ['sometimes','string','max:255'],
            'description' => ['sometimes','nullable','string'],
            'priority' => ['sometimes','in:low,medium,high,urgent'],
            'status' => ['sometimes','in:todo,assigned,in_progress,pending_approval,done,rejected,blocked'],
            'dueDate' => ['sometimes','nullable','date'],
            'assignees' => ['sometimes','array'],
            'assignees.*' => ['exists:users,id'],
        ];
    }
}
