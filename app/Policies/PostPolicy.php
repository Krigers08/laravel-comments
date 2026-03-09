<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Determine if the user can view the post.
     */
    public function view(?User $user, Post $post): Response
    {
        // Check if post is published (public)
        if ($post->status_id === 1 || ($post->status && $post->status->name === 'published')) {
            return Response::allow();
        }

        // Only owner can view non-published posts
        if ($user && $user->id === $post->user_id) {
            return Response::allow();
        }

        return Response::deny("You cannot view this post");
    }

    /**
     * Determine if the user can create a post.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the post.
     */
    public function update(User $user, Post $post): Response
    {
        return $user->id === $post->user_id ? Response::allow() : Response::deny("You do not own this post");
    }

    /**
     * Determine if the user can delete the post.
     */
    public function delete(User $user, Post $post): Response
    {
        return $user->id === $post->user_id ? Response::allow() : Response::deny("You do not own this post");
    }

    /**
     * Determine if the user can comment on the post.
     */
    public function comment(User $user, Post $post): Response
    {
        // User can comment on their own posts and published posts
        if ($user->id === $post->user_id) {
            return Response::allow();
        }

        // Check if post is published
        if ($post->status_id === 1 || ($post->status && $post->status->name === 'published')) {
            return Response::allow();
        }

        return Response::deny("You cannot comment on this post");
    }

    /**
     * Determine if the user can modify the post (for backward compatibility).
     */
    public function modify(User $user, Post $post): Response
    {
        return $this->update($user, $post);
    }
}
