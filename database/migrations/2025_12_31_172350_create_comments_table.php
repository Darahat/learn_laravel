<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            /*
            Constrained is very important for data integrity
            bescause it validate the id . like checke is the post_id is exist on post table
            and similar like ensure is user_id which is comes as foreignId is exist in user table
            */

            /*
            cascadeOnDelete is very important. like if post deleted all comments should be delted of this post
            as well as if user deleted all comments of him will be deleted
            */
            $table->foreignId('post_id')->constrained()->cascadeOnDelete()->index('comments_post_id_index');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->index('comments_user_id_index');
            $table->text('comment_body');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};