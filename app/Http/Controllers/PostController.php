<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller implements HasMiddleware
{
    public static function middleware() {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->guest()) {
            return Post::where('status_id', 1)->get();
        }

        $userId = auth()->id();
        return Post::where('status_id', 1)
            ->orWhere('user_id', $userId)
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Post::class);

        $fields = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'status_id' => 'sometimes|exists:post_statuses,id'
        ]);

        $fields['user_id'] = $request->user()->id;
        $fields['status_id'] = $fields['status_id'] ?? 1;

        $post = Post::create($fields);

        return $post;
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        Gate::authorize('view', $post);

        return $post->load(['user', 'status', 'comments.user', 'post_status']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $fields = $request->validate([
            'title' => 'sometimes|required|max:255',
            'body' => 'sometimes|required',
            'status_id' => 'sometimes|exists:post_statuses,id'
        ]);

        $post->update($fields);

        return $post;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();
        return ['message' => "The post ($post->id) has been deleted"];
    }
}
