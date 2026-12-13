<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Castle;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $request->user()->loadMissing('friends:id');

        $comments = Comment::with(['user', 'castle.user'])
            ->latest()
            ->get();

        return CommentResource::collection($comments);
    }

    public function store(Request $request, Castle $castle)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->loadMissing('friends:id');

        $comment = $request->user()->comments()->create([
            'castle_id' => $castle->id,
            'text' => $validated['text'],
        ]);
        $comment->load(['user', 'castle.user']);

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->loadMissing('friends:id');

        $comment->update([
            'text' => $validated['text'],
        ]);
        $comment->load(['user', 'castle.user']);

        return new CommentResource($comment);
    }
}
