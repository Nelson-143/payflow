<?php
// app/Http/Middleware/BiometricAuth.php

namespace App\Http\Middleware;

use App\Models\BiometricDevice;
use Closure;
use Illuminate\Http\Request;

class BiometricAuth
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-Key');

        if (!$apiKey) {
            return response()->json([
                'error' => 'API Key required'
            ], 401);
        }

        $device = BiometricDevice::where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'error' => 'Invalid API Key'
            ], 401);
        }

        // Attach device to request for use in controllers
        $request->merge(['biometric_device' => $device]);

        return $next($request);
    }
}
