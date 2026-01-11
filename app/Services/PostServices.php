<?php

namespace App\Services;

use App\Models\Post;

class PostServices
{
    /**
     * Create a new post and sync tags if provided.
     */
    public function create(array $data): Post
    {
        $post = Post::create($data);

        if (!empty($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        return $post;
    }    

    /**
     * Get all posts with eager loaded relationships.
     */
    public function getAllPostsWithRelations()
    {
        return Post::all();
    }

    /**
     * Find a post by ID.
     */
    public function findPostById($id)
    {
        return Post::findOrFail($id);
    }
}