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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('no_of_resumes')->default(2);
            $table->integer('no_of_cover_letters')->default(2);
            $table->integer('no_of_linkedin_posts')->default(2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_of_resumes', 'no_of_cover_letters', 'no_of_linkedin_posts']);
        });
    }
};
