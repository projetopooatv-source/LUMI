<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->date('date_of_birth')->nullable()->after('password');
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('preferred_language', 10)->default('pt_BR');
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_private')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);

            $table->dropColumn([
                'username',
                'date_of_birth',
                'country',
                'state',
                'city',
                'preferred_language',
                'avatar',
                'bio',
                'is_private',
            ]);
        });
    }
};