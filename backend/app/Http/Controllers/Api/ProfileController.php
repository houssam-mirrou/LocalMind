<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProfileController extends Controller
{
    #[OA\Get(
        path: '/api/profile',
        summary: 'Get user profile data',
        description: 'Retrieves the authenticated user\'s own questions and their list of favorite questions.',
        security: [['sanctum' => []]],
        tags: ['Profile']
    )]
    #[OA\Response(
        response: 200,
        description: 'Profile data retrieved successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'myQuestions', type: 'array', items: new OA\Items(type: 'object')),
                new OA\Property(property: 'favorites', type: 'array', items: new OA\Items(type: 'object'))
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function index(Request $request)
    {
        $user = User::find(auth('sanctum')->id());

        $myQuestions = $user->questions;
        $favorites = Favorite::with('question')->where('user_id', $user->id)->get();

        return response()->json([
            'myQuestions' => $myQuestions,
            'favorites' => $favorites
        ], 200);
    }
}
