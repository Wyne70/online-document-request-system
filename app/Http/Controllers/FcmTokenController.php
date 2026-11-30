<?php

namespace App\Http\Controllers;

use App\Models\FcmDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CSRF-protected endpoints for registering/removing the authenticated
 * user's FCM web push device tokens.
 */
class FcmTokenController extends Controller
{
    /**
     * Register (or refresh) the current device token for the logged-in user.
     * Idempotent — safe to call on every login / token refresh.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'min:32'],
            'device_name' => ['nullable', 'string', 'max:120'],
            'platform' => ['nullable', 'in:web,android,ios'],
        ]);

        $device = FcmDevice::register(
            $request->user(),
            $validated['token'],
            $validated['device_name'] ?? null,
            $validated['platform'] ?? 'web'
        );

        return response()->json([
            'registered' => true,
            'device_id' => $device->id,
            'enabled' => true,
        ]);
    }

    /**
     * Remove the current device token (Disable Notifications on this device).
     */
    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $deleted = FcmDevice::where('user_id', $request->user()->id)
            ->where('token_hash', FcmDevice::hashToken($validated['token']))
            ->delete();

        return response()->json([
            'removed' => (bool) $deleted,
            'enabled' => false,
        ]);
    }

    /**
     * Whether the current device token is registered for the logged-in user.
     */
    public function status(Request $request): JsonResponse
    {
        $token = $request->query('token');

        $enabled = $token
            ? FcmDevice::where('user_id', $request->user()->id)
                ->where('token_hash', FcmDevice::hashToken($token))
                ->exists()
            : false;

        $deviceCount = FcmDevice::where('user_id', $request->user()->id)->count();

        return response()->json([
            'enabled' => $enabled,
            'device_count' => $deviceCount,
        ]);
    }
}
