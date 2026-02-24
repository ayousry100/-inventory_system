<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/login',
        summary: 'User login',
        tags: ['Authentication']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'password', type: 'string')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Successful login')]
    #[OA\Response(response: 422, description: 'Validation error')]
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->jsonResponse(true, [
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful.');
    }

    #[OA\Post(
        path: '/api/logout',
        summary: 'User logout',
        tags: ['Authentication'],
        security: [['apiAuth' => []]]
    )]
    #[OA\Response(response: 200, description: 'Successful logout')]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->jsonResponse(true, [], 'Logged out successfully.');
    }
}
