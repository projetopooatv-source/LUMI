<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fandom_user', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('fandom_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamp('joined_at')->useCurrent();

            $table->unique(['user_id', 'fandom_id']);
        });
    }

    public function down(): void
    {
        Schema::table('fandom_user', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['fandom_id']);
            $table->dropUnique(['user_id', 'fandom_id']);

            $table->dropColumn(['user_id', 'fandom_id', 'joined_at']);
        });
    }
};