<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA; // <-- Required Import

class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/register',
        summary: 'Register a new user',
        description: 'Creates a new user account and returns the user object.',
        tags: ['Authentication']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'name', type: 'string', minLength: 5, maxLength: 255, example: 'John Doe'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                new OA\Property(property: 'password', type: 'string', minLength: 5, format: 'password', example: 'secret123'),
                new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'secret123')
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'User registered successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'user', type: 'object'),
                new OA\Property(property: 'message', type: 'string', example: "You've being Registred Successfully")
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation Errors')]
    public function register(Request $request) {
        $request->validate([
            'name' => 'string|required|min:5|max:255',
            'email' => 'email|required|min:5|max:255|unique:users',
            'password' => 'string|required|min:5|max:255|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'You\'ve being Registred Successfully'
        ], 201);
    }

    #[OA\Post(
        path: '/api/login',
        summary: 'Authenticate user and get token',
        description: 'Logs in a user with email and password, returning a Sanctum Bearer token.',
        tags: ['Authentication']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'secret123')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Successful login',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'user', type: 'object'),
                new OA\Property(property: 'token', type: 'string', example: '1|LaravelSanctumToken...'),
                new OA\Property(property: 'message', type: 'string', example: "You've successfuly logged in !!")
            ]
        )
    )]
    #[OA\Response(
        response: 401,
        description: 'Invalid Credentials',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Invalid Credentials')
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation Errors')]
    public function login(Request $request) {
        $request->validate([
            'email' => 'email|required',
            'password' => 'string|min:5'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = User::where('email', $request->email)->firstOrFail();
            $token = $user->createToken('auth')->plainTextToken;
            return response()->json([
                'user' => $user,
                'token' => $token,
                'message' => 'You\'ve successfuly logged in !!'
            ], 200);
        }

        return response()->json([
            'message' => 'Invalid Credentials'
        ], 401);
    }

    #[OA\Post(
        path: '/api/logout',
        summary: 'Log out the user',
        description: 'Revokes the current Sanctum token, logging the user out.',
        security: [['sanctum' => []]],
        tags: ['Authentication']
    )]
    #[OA\Response(
        response: 200,
        description: 'Successfully logged out',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'You have been successfully logged out')
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'You have been successfully logged out'
        ], 200);
    }

    #[OA\Get(
        path: '/api/user',
        summary: 'Get authenticated user details',
        description: 'Returns the data of the currently authenticated user.',
        security: [['sanctum' => []]],
        tags: ['Authentication']
    )]
    #[OA\Response(
        response: 200,
        description: 'Current user object retrieved',
        content: new OA\JsonContent(type: 'object')
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function fetchUser(Request $request) {
        return response()->json($request->user(), 200);
    }
}
