<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProjectResource",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "name", type: "string", example: "My Project"),
        new OA\Property(property: "description", type: "string", nullable: true, example: "A sample project"),
        new OA\Property(property: "status", type: "string", enum: ["active", "completed", "archived"], example: "active"),
        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-08-24T10:00:00Z"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2026-08-24T10:00:00Z")
    ]
)]
class ProjectResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            // 'tasks_count' => $this->whenCounted('tasks'), // Example of conditional
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
