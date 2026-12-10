<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'dueDate' => optional($this->due_date)->toISOString(),
            'assignees' => $this->whenLoaded('assignees', fn () => $this->assignees->map(fn ($u) => [
                '_id' => (string) $u->id,
                'name' => $u->name,
                'email' => $u->email,
            ])),
            'createdBy' => $this->whenLoaded('creator', fn () => [
                '_id' => (string) $this->creator->id,
                'name' => $this->creator->name,
                'email' => $this->creator->email,
            ]),
            'statusHistory' => $this->status_history,
            'comments' => $this->comments,
            'files' => $this->files ?? [],
            'submitted' => $this->submitted ?? false,
            'submittedAt' => optional($this->submitted_at)->toISOString(),
            'submittedBy' => $this->submitted_by,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
