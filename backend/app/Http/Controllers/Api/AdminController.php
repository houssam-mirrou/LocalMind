<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Response;
use App\Models\User;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AdminController extends Controller
{
    #[OA\Get(
        path: '/api/admin',
        summary: 'Get admin dashboard statistics and data',
        description: 'Retrieves total counts for users, questions, and responses, along with full lists of all questions and users.',
        security: [['sanctum' => []]],
        tags: ['Admin']
    )]
    #[OA\Response(
        response: 200,
        description: 'Successful operation',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'questions', type: 'array', items: new OA\Items(type: 'object')),
                new OA\Property(property: 'users', type: 'array', items: new OA\Items(type: 'object')),
                new OA\Property(
                    property: 'stats',
                    properties: [
                        new OA\Property(property: 'total_users', type: 'integer', example: 150),
                        new OA\Property(property: 'total_questions', type: 'integer', example: 320),
                        new OA\Property(property: 'total_responses', type: 'integer', example: 850),
                    ],
                    type: 'object'
                )
            ],
            type: 'object'
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated. Missing or invalid Sanctum token.')]

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_questions' => Question::count(),
            'total_responses' => Response::count()
        ];
        $questions = Question::with('user')->get();
        $users = User::all();
        return response()->json([
            'questions' => $questions,
            'users' => $users,
            'stats' => $stats
        ], 200);
    }

    #[OA\Delete(
        path: '/api/admin/users/{id}',
        summary: 'Delete a user',
        description: 'Deletes a specific user by ID. Admins are prevented from deleting their own accounts.',
        security: [['sanctum' => []]],
        tags: ['Admin']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID of the user to delete',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 5)
    )]
    #[OA\Response(
        response: 200,
        description: 'User deleted successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: "You've deleted this user successfully")
            ]
        )
    )]
    #[OA\Response(response: 404, description: 'User not found')]
    #[OA\Response(
        response: 405,
        description: 'Method Not Allowed (Attempted to delete self)',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: "You can't delete yourself")
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated.')]

    public function destroy($id)
    {
        if ($id === auth('sanctum')->id()) {
            return response()->json([
                'message' => 'You can\'t delete yourself'
            ], 405);
        }
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json([
            'message' => 'You\'ve deleted this user successfully'
        ], 200);
    }
}
