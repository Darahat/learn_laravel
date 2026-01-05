<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $fillable =[
        'post_id',
        'user_id',
        'comment_body',
    ];
/*
    Relationship with post
    Assuming a comment belongs to post
    */
    public function post():BelongsTo {
       return $this->belongsTo(Post::class);
    }
/*
    Relationship with user
    Assuming a comment belongs to user
    */
    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }
}
