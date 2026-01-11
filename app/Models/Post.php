<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
/**
 * Post Model
 *
 * Represents a blog post in the application.
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $user_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Comment[] $comments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Tag[] $tags
 */
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    /*
    These attributes that are mass assignable
    */
    protected $fillable = [
        'title',
        'description',
        'user_id', // Add this if user belongs to users
    ];

    /*
    Relationship with user
    Assuming a post belongs to user
    */
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    Relationship with comment
    Assuming a post has many comments
    */

    public function comments():HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /*
    Relationship with Tag
    Assuming many posts has many tags
    */

    public function tags():BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /*
      Get the number of comments for the post
      Useful for displaying count without loading all comments
      @return int
    */
    public function getCommentCountAttribute():int{
        // Cache this if needed for performance
        return $this->comments()->count();
    }
    /**
     * The relationships to always eager load.
     * Note: Only include relationships used in >90% of queries.
     *
     * @var array<string>
     */
    protected $with = ['user','tags', 'comments'];
}
