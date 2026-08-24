<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Task Management System API",
    description: "API for managing projects and tasks with authentication."
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Schema(
    schema: "ErrorResponse",
    type: "object",
    properties: [
        new OA\Property(property: "status", type: "string", example: "error"),
        new OA\Property(property: "message", type: "string", example: "Error message"),
        new OA\Property(property: "errors", type: "object", nullable: true, example: [])
    ]
)]
class SchemaController extends \App\Http\Controllers\Controller
{
    // Just for holding component annotations
}
