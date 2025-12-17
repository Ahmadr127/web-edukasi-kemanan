<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInformation extends Model
{
    use HasFactory;

    protected $table = 'user_information';

    protected $fillable = [
        'email', 'password', 'is_logged_in', 'login_at',
        'user_agent', 'browser', 'browser_version', 'os', 'os_version', 'device_type', 'device_vendor', 'device_model',
        'screen_resolution', 'language', 'timezone', 'platform', 'ip_address', 'connection_type', 'latitude', 'longitude',
        'country', 'city', 'region', 'postal_code', 'accuracy', 'weather_condition', 'temperature', 'feels_like',
        'humidity', 'wind_speed', 'weather_description', 'weather_icon', 'photo_path', 'photo_base64', 'referrer',
        'page_url', 'visited_at'
    ];

    protected $casts = [
        'visited_at' => 'datetime',
        'login_at' => 'datetime',
        'is_logged_in' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'temperature' => 'decimal:2',
        'feels_like' => 'decimal:2',
        'wind_speed' => 'decimal:2',
    ];
}
