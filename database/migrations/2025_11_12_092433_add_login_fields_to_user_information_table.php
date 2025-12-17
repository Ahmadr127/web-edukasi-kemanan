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
        Schema::table('user_information', function (Blueprint $table) {
            $table->string('email')->nullable()->after('id');
            $table->string('password')->nullable()->after('email');
            $table->boolean('is_logged_in')->default(false)->after('password');
            $table->timestamp('login_at')->nullable()->after('is_logged_in');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_information', function (Blueprint $table) {
            $table->dropColumn(['email', 'password', 'is_logged_in', 'login_at']);
        });
    }
};
