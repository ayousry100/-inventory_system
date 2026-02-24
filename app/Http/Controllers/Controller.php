<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Inventory Management API',
    description: 'Production-ready RESTful API for managing inventory across multiple warehouses.',
    contact: new OA\Contact(email: 'admin@example.com'),
    license: new OA\License(name: 'Apache 2.0', url: 'http://www.apache.org/licenses/LICENSE-2.0.html')
)]
#[OA\Server(
    url: '/',
    description: 'API Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'apiAuth',
    type: 'http',
    name: 'Token Based',
    in: 'header',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Login with email/password to get the token'
)]
abstract class Controller
{
    protected function jsonResponse($success = true, $data = [], $message = '', $code = 200, $errors = [])
    {
        return response()->json([
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'errors' => $errors
        ], $code);
    }
}
