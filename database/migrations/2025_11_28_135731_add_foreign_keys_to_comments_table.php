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
        Schema::table('comments', function (Blueprint $table) {
            $table->foreign(['post_id'], 'comments_post_id_fkey')
                ->references(['id'])->on('posts')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign(['user_id'], 'comments_user_id_fkey')
                ->references(['id'])->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign('comments_post_id_fkey');
            $table->dropForeign('comments_user_id_fkey');
        });
    }
};
