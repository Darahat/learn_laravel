<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     /**
     * Run the migrations.
     * Creates the pivot table for post-tag many-to-many relationship.
     * Uses composite primary key instead of surrogate id.
     */
    public function up(): void
    {
        Schema::create('post_tag', function (Blueprint $table) {
            $table->primary(['post_id', 'tag_id']);
            $table->foreignId('post_id')->constrained()->cascadeOnDelete()->index('post_tag_post_id_index');
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete()->index('post_tag_tag_id_index');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
