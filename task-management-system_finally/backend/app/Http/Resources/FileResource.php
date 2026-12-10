<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class FileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            '_id' => (string) $this->id, // Keep for backward compatibility
            'filename' => basename($this->path),
            'name' => $this->filename_original, // For frontend compatibility
            'originalName' => $this->filename_original,
            'mimetype' => $this->mime_type,
            'size' => (int) $this->size,
            'path' => url('api/v1/storage/' . $this->path),
            'url' => url('api/v1/storage/' . $this->path),
            'uploadedBy' => $this->whenLoaded('uploader', fn () => [
                'id' => (string) $this->uploader->id,
                '_id' => (string) $this->uploader->id,
                'name' => $this->uploader->name,
                'email' => $this->uploader->email,
            ]),
            'task' => $this->whenLoaded('task', fn () => $this->task ? [
                'id' => (string) $this->task->id,
                '_id' => (string) $this->task->id,
                'title' => $this->task->title,
            ] : null),
            'taskId' => $this->task_id,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
