<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            '_id' => (string) $this->id, // Keep for backward compatibility
            'userId' => (string) $this->user_id,
            'type' => $this->type,
            'data' => $this->data,
            'readAt' => $this->read_at?->toISOString(),
            'isRead' => !is_null($this->read_at),
            'user' => $this->whenLoaded('user', fn () => [
                'id' => (string) $this->user->id,
                '_id' => (string) $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
