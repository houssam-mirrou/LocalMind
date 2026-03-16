<?php

namespace App\Http\Controllers;
use OpenApi\Attributes as OA;

#[OA\Info(version: "1.0.0", description: "My API Documentation", title: "API Docs")]
#[OA\Server(url: "http://localhost:8000/api", description: "Local API Server")]
#[OA\SecurityScheme(securityScheme: 'sanctum', type: 'http', scheme: 'bearer')]

abstract class Controller
{
    //
}
