<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    /**
     * Determine if the user can view the comment.
     */
    public function view(?User $user, Comment $comment): Response
    {
        // Check if the comment belongs to a published post
        $post = $comment->post;
        if ($post->status_id === 1 || ($post->status && $post->status->name === 'published')) {
            return Response::allow();
        }

        // Only owner of post or comment owner can view
        if ($user && ($user->id === $post->user_id || $user->id === $comment->user_id)) {
            return Response::allow();
        }

        return Response::deny("You cannot view this comment");
    }

    /**
     * Determine if the user can update the comment.
     */
    public function update(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id ? Response::allow() : Response::deny("You do not own this comment");
    }

    /**
     * Determine if the user can delete the comment.
     */
    public function delete(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id ? Response::allow() : Response::deny("You do not own this comment");
    }

    /**
     * Determine if the user can modify the comment (for backward compatibility).
     */
    public function modify(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id ? Response::allow() : Response::deny("You do not own this comment");
    }
}
