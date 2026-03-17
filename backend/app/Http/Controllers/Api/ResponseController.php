<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Response;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA; // <-- Required Import

class ResponseController extends Controller
{
    #[OA\Post(
        path: '/api/questions/{questionId}/responses',
        summary: 'Add a response to a question',
        description: 'Creates a new response (answer) for a specific question.',
        security: [['sanctum' => []]],
        tags: ['Responses']
    )]
    #[OA\Parameter(
        name: 'questionId',
        description: 'ID of the question being answered',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['body'],
            properties: [
                new OA\Property(property: 'body', type: 'string', minLength: 5, example: 'Here is the solution to your problem...')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Response created successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: "You've responded to the question"),
                new OA\Property(property: 'response', type: 'object')
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation Errors')]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function store(Request $request, string $questionId)
    {
        $request->validate([
            'body' => 'required|string|min:5'
        ]);

        $responseModel = Response::create([
            'body' => $request->body,
            'question_id' => $questionId,
            'user_id' => auth('sanctum')->id(),
        ]);

        $responseModel = Response::with('user')->find($responseModel->id);

        // Fixed the redirect()->json() bug here!
        return response()->json([
            'message' => 'You\'ve responded to the question',
            'response' => $responseModel
        ], 200);
    }

    #[OA\Delete(
        path: '/api/responses/{id}',
        summary: 'Delete a response',
        description: 'Removes a specific response from the database.',
        security: [['sanctum' => []]],
        tags: ['Responses']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID of the response to delete',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Response deleted successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'It has been deleted successfully')
            ]
        )
    )]
    #[OA\Response(response: 404, description: 'Response not found')]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function destroy(string $id)
    {
        $response = Response::findOrFail($id);
        $user = auth('sanctum')->user();

        if ($response->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $response->delete();

        return response()->json([
            'message' => 'It has been deleted successfully'
        ], 200);
    }
}
