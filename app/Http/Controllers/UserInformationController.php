<?php

namespace App\Http\Controllers;

use App\Models\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class UserInformationController extends Controller
{
    public function index()
    {
        $data = UserInformation::latest()->paginate(20);
        return view('userinfo.index', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $payload = $request->all();

            // Save photo from base64 if present
            $photoPath = null;
            if (!empty($payload['photo_base64'])) {
                $photoData = $payload['photo_base64'];
                if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
                    $photoData = substr($photoData, strpos($photoData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif

                    $photoData = base64_decode($photoData);
                    if ($photoData === false) {
                        throw new \Exception('Base64 decode failed');
                    }

                    $fileName = 'user_photos/' . date('Ymd_His') . '_' . uniqid() . '.' . $type;
                    Storage::disk('public')->put($fileName, $photoData);
                    $photoPath = 'storage/' . $fileName;
                }
            }

            // Check if user is logged in and get their info
            $userId = Session::get('user_id');
            $userEmail = Session::get('user_email');
            $isLoggedIn = Session::get('is_logged_in', false);

            // If user is logged in, update their existing record instead of creating new one
            if ($userId && $isLoggedIn) {
                $existingUser = UserInformation::find($userId);
                if ($existingUser) {
                    // Update existing user record with new tracking data
                    $existingUser->update([
                        'user_agent' => $request->header('User-Agent') ?? $payload['user_agent'] ?? $existingUser->user_agent,
                        'browser' => $payload['browser'] ?? $existingUser->browser,
                        'browser_version' => $payload['browser_version'] ?? $existingUser->browser_version,
                        'os' => $payload['os'] ?? $existingUser->os,
                        'os_version' => $payload['os_version'] ?? $existingUser->os_version,
                        'device_type' => $payload['device_type'] ?? $existingUser->device_type,
                        'device_vendor' => $payload['device_vendor'] ?? $existingUser->device_vendor,
                        'device_model' => $payload['device_model'] ?? $existingUser->device_model,
                        'screen_resolution' => $payload['screen_resolution'] ?? $existingUser->screen_resolution,
                        'language' => $payload['language'] ?? $existingUser->language,
                        'timezone' => $payload['timezone'] ?? $existingUser->timezone,
                        'platform' => $payload['platform'] ?? $existingUser->platform,
                        'ip_address' => $request->ip(),
                        'connection_type' => $payload['connection_type'] ?? $existingUser->connection_type,
                        'latitude' => $payload['latitude'] ?? $existingUser->latitude,
                        'longitude' => $payload['longitude'] ?? $existingUser->longitude,
                        'country' => $payload['country'] ?? $existingUser->country,
                        'city' => $payload['city'] ?? $existingUser->city,
                        'region' => $payload['region'] ?? $existingUser->region,
                        'postal_code' => $payload['postal_code'] ?? $existingUser->postal_code,
                        'accuracy' => $payload['accuracy'] ?? $existingUser->accuracy,
                        'weather_condition' => $payload['weather_condition'] ?? $existingUser->weather_condition,
                        'temperature' => $payload['temperature'] ?? $existingUser->temperature,
                        'feels_like' => $payload['feels_like'] ?? $existingUser->feels_like,
                        'humidity' => $payload['humidity'] ?? $existingUser->humidity,
                        'wind_speed' => $payload['wind_speed'] ?? $existingUser->wind_speed,
                        'weather_description' => $payload['weather_description'] ?? $existingUser->weather_description,
                        'weather_icon' => $payload['weather_icon'] ?? $existingUser->weather_icon,
                        'photo_path' => $photoPath ?? $existingUser->photo_path,
                        'referrer' => $payload['referrer'] ?? $existingUser->referrer,
                        'page_url' => $payload['page_url'] ?? $existingUser->page_url,
                        'visited_at' => $payload['visited_at'] ?? now(),
                    ]);
                    return response()->json(['success' => true, 'id' => $existingUser->id, 'updated' => true]);
                }
            }

            // Create new record for non-logged in users or if logged in user not found
            $record = UserInformation::create([
                'email' => $userEmail,
                'is_logged_in' => $isLoggedIn,
                'login_at' => $isLoggedIn ? now() : null,
                'user_agent' => $request->header('User-Agent') ?? $payload['user_agent'] ?? null,
                'browser' => $payload['browser'] ?? null,
                'browser_version' => $payload['browser_version'] ?? null,
                'os' => $payload['os'] ?? null,
                'os_version' => $payload['os_version'] ?? null,
                'device_type' => $payload['device_type'] ?? null,
                'device_vendor' => $payload['device_vendor'] ?? null,
                'device_model' => $payload['device_model'] ?? null,
                'screen_resolution' => $payload['screen_resolution'] ?? null,
                'language' => $payload['language'] ?? null,
                'timezone' => $payload['timezone'] ?? null,
                'platform' => $payload['platform'] ?? null,
                'ip_address' => $request->ip(),
                'connection_type' => $payload['connection_type'] ?? null,
                'latitude' => $payload['latitude'] ?? null,
                'longitude' => $payload['longitude'] ?? null,
                'country' => $payload['country'] ?? null,
                'city' => $payload['city'] ?? null,
                'region' => $payload['region'] ?? null,
                'postal_code' => $payload['postal_code'] ?? null,
                'accuracy' => $payload['accuracy'] ?? null,
                'weather_condition' => $payload['weather_condition'] ?? null,
                'temperature' => $payload['temperature'] ?? null,
                'feels_like' => $payload['feels_like'] ?? null,
                'humidity' => $payload['humidity'] ?? null,
                'wind_speed' => $payload['wind_speed'] ?? null,
                'weather_description' => $payload['weather_description'] ?? null,
                'weather_icon' => $payload['weather_icon'] ?? null,
                'photo_path' => $photoPath,
                'photo_base64' => null, // we store only path to reduce DB size
                'referrer' => $payload['referrer'] ?? null,
                'page_url' => $payload['page_url'] ?? null,
                'visited_at' => $payload['visited_at'] ?? now(),
            ]);

            return response()->json(['success' => true, 'id' => $record->id]);
        } catch (\Throwable $e) {
            Log::error('Store user info error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error saving data'], 500);
        }
    }

    public function destroy(UserInformation $userInformation)
    {
        try {
            if ($userInformation->photo_path) {
                // Try to delete stored photo
                $publicPrefix = 'storage/';
                if (str_starts_with($userInformation->photo_path, $publicPrefix)) {
                    $relative = substr($userInformation->photo_path, strlen($publicPrefix));
                    Storage::disk('public')->delete($relative);
                }
            }
            $userInformation->delete();
            return redirect()->back()->with('status', 'Data berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data');
        }
    }

    public function deleteAll()
    {
        // Only super admin can delete all data
        if (!Auth::check() || Auth::user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Super Admin yang dapat menghapus semua data.');
        }

        try {
            // Delete all photos first
            $userInfos = UserInformation::whereNotNull('photo_path')->get();
            foreach ($userInfos as $userInfo) {
                if ($userInfo->photo_path) {
                    $publicPrefix = 'storage/';
                    if (str_starts_with($userInfo->photo_path, $publicPrefix)) {
                        $relative = substr($userInfo->photo_path, strlen($publicPrefix));
                        Storage::disk('public')->delete($relative);
                    }
                }
            }

            // Delete all records
            UserInformation::truncate();
            
            return redirect()->back()->with('status', 'Semua data berhasil dihapus');
        } catch (\Throwable $e) {
            Log::error('Delete all error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus semua data');
        }
    }
}
