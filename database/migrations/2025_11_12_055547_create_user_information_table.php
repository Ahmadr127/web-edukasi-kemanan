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
        Schema::create('user_information', function (Blueprint $table) {
            $table->id();
            
            // Device Information
            $table->string('user_agent')->nullable();
            $table->string('browser')->nullable();
            $table->string('browser_version')->nullable();
            $table->string('os')->nullable();
            $table->string('os_version')->nullable();
            $table->string('device_type')->nullable(); // mobile, tablet, desktop
            $table->string('device_vendor')->nullable();
            $table->string('device_model')->nullable();
            $table->string('screen_resolution')->nullable();
            $table->string('language')->nullable();
            $table->string('timezone')->nullable();
            $table->string('platform')->nullable();
            
            // Network Information
            $table->string('ip_address')->nullable();
            $table->string('connection_type')->nullable();
            
            // Location Information
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('postal_code')->nullable();
            $table->integer('accuracy')->nullable(); // in meters
            
            // Weather Information
            $table->string('weather_condition')->nullable();
            $table->decimal('temperature', 5, 2)->nullable();
            $table->decimal('feels_like', 5, 2)->nullable();
            $table->integer('humidity')->nullable();
            $table->decimal('wind_speed', 5, 2)->nullable();
            $table->string('weather_description')->nullable();
            $table->string('weather_icon')->nullable();
            
            // Photo
            $table->text('photo_path')->nullable(); // path to stored photo
            $table->text('photo_base64')->nullable(); // base64 encoded photo
            
            // Additional Info
            $table->string('referrer')->nullable();
            $table->string('page_url')->nullable();
            $table->timestamp('visited_at')->nullable();
            
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('ip_address');
            $table->index('visited_at');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_information');
    }
};
