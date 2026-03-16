<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class FavoriteController extends Controller
{
    #[OA\Get(
        path: '/api/favorites',
        summary: 'Get user favorites',
        description: 'Retrieves a list of all favorite questions for the authenticated user.',
        security: [['sanctum' => []]],
        tags: ['Favorites']
    )]
    #[OA\Response(
        response: 200,
        description: 'Favorites retrieved successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'favorites', type: 'array', items: new OA\Items(type: 'object'))
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function index() {
        $current_user = User::findOrFail(auth('sanctum')->id());
        $favorites = $current_user->favorites()->with('user')->get();
        return response()->json([
            'favorites'=>$favorites
        ],200);
    }

    #[OA\Post(
        path: '/api/favorites/{questionId}/toggle',
        summary: 'Toggle favorite status on a question',
        description: 'Likes or dislikes a question for the currently authenticated user based on its current state.',
        security: [['sanctum' => []]],
        tags: ['Favorites']
    )]
    #[OA\Parameter(
        name: 'questionId',
        description: 'ID of the question to like/dislike',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Successfully toggled favorite status',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'the question is liked successfully')
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    #[OA\Response(response: 500, description: 'Internal server problem')]


    public function toggle(string $questionId){
        $userId = auth('sanctum')->id();
        $favourite = Favorite::where('user_id',$userId)->where('question_id',$questionId)->first();
        if($favourite){
            $favourite->delete();
            return response()->json([
                'message'=>'the question being disliked successfully'
            ],200);
        }
        else {
            Favorite::create([
                'user_id'=>$userId,
                'question_id'=>$questionId
            ]);
            return response()->json([
                'message'=>'the question is liked successfully'
            ],200);
        }
        return response()->json([
            'message'=>'internal server problem'
        ],500);
    }

}
