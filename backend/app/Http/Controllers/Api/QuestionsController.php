<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Question;
use App\Models\Response;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA; // <-- Required Import

class QuestionsController extends Controller
{
    #[OA\Get(
        path: '/api/questions',
        summary: 'Get all questions',
        description: 'Retrieves a list of all questions along with their associated user data.',
        tags: ['Questions']
    )]
    #[OA\Response(
        response: 200,
        description: 'List of questions retrieved successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'questions', type: 'array', items: new OA\Items(type: 'object'))
            ]
        )
    )]
    public function index()
    {
        $questions = Question::with('user')->withCount('responses')->get();
        return response()->json([
            'questions' => $questions
        ], 200);
    }

    #[OA\Post(
        path: '/api/questions/store',
        summary: 'Create a new question',
        description: 'Stores a new question in the database linked to the authenticated user.',
        security: [['sanctum' => []]],
        tags: ['Questions']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'body'],
            properties: [
                new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'How do I use Docker?'),
                new OA\Property(property: 'body', type: 'string', minLength: 10, example: 'I am trying to containerize my Laravel app but hitting an issue...')
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Question created successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'question', type: 'object'),
                new OA\Property(property: 'message', type: 'string', example: "You'r question been created successfully. ")
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation Errors')]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
        ]);

        $question = Question::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => auth('sanctum')->id(),
        ]);

        return response()->json([
            'question' => $question,
            'message' => 'You\'r question been created successfully. '
        ], 201);
    }

    #[OA\Get(
        path: '/api/questions/{id}',
        summary: 'Get a specific question',
        description: 'Retrieves the details of a single question by its ID.',
        tags: ['Questions']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'Question ID',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Question retrieved successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'question', type: 'object')
            ]
        )
    )]
    #[OA\Response(response: 404, description: 'Question not found')]
    public function show(string $id)
    {
        $question = Question::with(['user', 'responses'])->findOrFail($id);
        $isfavorite = false;

        if (auth('sanctum')->check()) {
            $isfavorite = Favorite::where('user_id', auth('sanctum')->id())
                                ->where('question_id', $id)
                                ->exists();
        }

        return response()->json([
            'question' => $question,
            'isfavorite' => $isfavorite
        ], 200);
    }

    #[OA\Get(
        path: '/api/questions/{id}/edit',
        summary: 'Get question data for editing',
        description: 'Retrieves the question data to populate an edit form on the frontend.',
        tags: ['Questions']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'Question ID',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(response: 200, description: 'Question data retrieved')]
    #[OA\Response(response: 404, description: 'Question not found')]
    public function edit(string $id) {
        $question = Question::findOrFail($id);
        return response()->json([
            'question' => $question
        ], 200);
    }

    #[OA\Post(
        path: '/api/questions/{id}/update',
        summary: 'Update a question',
        description: 'Updates the title and body of an existing question.',
        security: [['sanctum' => []]],
        tags: ['Questions']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'Question ID',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'body'],
            properties: [
                new OA\Property(property: 'title', type: 'string', maxLength: 255),
                new OA\Property(property: 'body', type: 'string', minLength: 10)
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Question updated successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: "You've updated the question successfully")
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation Errors')]
    #[OA\Response(response: 404, description: 'Question not found')]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
        ]);

        $question = Question::findOrFail($id);
        $question->update([
            'title' => $request->title,
            'body' => $request->body
        ]);

        return response()->json([
            'message' => 'You\'ve updated the question successfully'
        ], 200);
    }

    #[OA\Delete(
        path: '/api/questions/{id}',
        summary: 'Delete a question',
        description: 'Removes a specific question from the database.',
        security: [['sanctum' => []]],
        tags: ['Questions']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'Question ID to delete',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Question deleted successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'It has been deleted successfully')
            ]
        )
    )]
    #[OA\Response(response: 404, description: 'Question not found')]
    #[OA\Response(response: 401, description: 'Unauthenticated')]
    public function destroy(string $id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return response()->json([
            'message' => 'It has been deleted successfully'
        ], 200);
    }
}
