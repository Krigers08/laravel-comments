<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public static function middleware() {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }
    public function index(Post $post)
    {
        if ($post->status_id !== 1 && (!auth()->user() || auth()->user()->id !== $post->user_id)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $post->comments;
    }

    public function store(Request $request, Post $post)
    {
        Gate::authorize('comment', $post);

        $fields = $request->validate([
            'content' => 'required|max:255'
        ]);
        
        $comment = $post->comments()->create([
            'content' => $fields['content'],
            'user_id' => $request->user()->id
        ]);

        return $comment;
    }

    public function show(Post $post, Comment $comment)
    {
        return $comment;
    }

    public function update(Request $request, Post $post, Comment $comment)
    {
        Gate::authorize('modify', $comment);

        $fields = $request->validate([
            'content' => 'required|max:255'
        ]);

        $comment->update($fields);

        return $comment;
    }

    public function destroy(Post $post, Comment $comment)
    {
        Gate::authorize('modify', $comment);

        $comment->delete();

        return ['message' => 'Comment deleted'];
    }
}