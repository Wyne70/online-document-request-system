<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FcmDevice extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'token_hash',
        'device_name',
        'platform',
        'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
        ];
    }

    /**
     * The user account this device token belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hash an FCM token for duplicate detection (raw tokens are too long to index).
     */
    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Register (or refresh) a device token for the given user. Idempotent —
     * re-registering the same token simply updates the record.
     */
    public static function register(User $user, string $token, ?string $deviceName = null, string $platform = 'web'): self
    {
        return static::updateOrCreate(
            ['token_hash' => static::hashToken($token)],
            [
                'user_id' => $user->id,
                'token' => $token,
                'device_name' => $deviceName,
                'platform' => $platform,
                'last_used_at' => now(),
            ]
        );
    }

    /**
     * All valid device tokens belonging to the user.
     *
     * @return array<int, string>
     */
    public static function tokensForUser(User $user): array
    {
        return $user->fcmDevices()->pluck('token')->all();
    }
}
