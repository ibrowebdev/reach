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
            $table->integer('ai_credits')->default(3)->after('email');
            $table->date('credits_reset_date')->nullable()->after('ai_credits');
            $table->boolean('is_premium')->default(false)->after('credits_reset_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ai_credits', 'credits_reset_date', 'is_premium']);
        });
    }
};
