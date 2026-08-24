<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TaskResource",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "title", type: "string", example: "Complete API documentation"),
        new OA\Property(property: "description", type: "string", nullable: true, example: "Finish documenting all endpoints"),
        new OA\Property(property: "priority", type: "string", example: "high"),
        new OA\Property(property: "status", type: "string", example: "in_progress"),
        new OA\Property(property: "due_date", type: "string", format: "date", nullable: true, example: "2026-12-31"),
        new OA\Property(property: "is_overdue", type: "boolean", example: false),
        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-08-24T10:00:00Z"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2026-08-24T10:00:00Z"),
    ]
)]
class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
            'due_date' => $this->due_date,
            'is_overdue' => $this->isOverdue(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
