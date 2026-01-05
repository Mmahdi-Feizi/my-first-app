<?php

// app/Services/RefreshTokenService.php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Exception;

class RefreshTokenService
{
    public static function generate(): string
    {
        return bin2hex(random_bytes(60)); // 120 کاراکتر کاملاً امن
    }

    public static function create(int $userId, int $expiresInDays = 60): array
    {
        $plain = self::generate();
        $hashed = hash('sha256', $plain);
        $expiresAt = Carbon::now()->addDays($expiresInDays);

        DB::table('refresh_tokens')->insert([
            'user_id' => $userId,
            'token' => $hashed,
            'expires_at' => $expiresAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'refresh_token' => $plain,
            'expires_at' => $expiresAt->toDateTimeString(),
        ];
    }

    public static function findUserByToken(string $plainToken): ?int
    {
        $hashed = hash('sha256', $plainToken);

        $record = DB::table('refresh_tokens')
            ->where('token', $hashed)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) return null;

        // یک‌بار مصرف (توصیه می‌شه)
        DB::table('refresh_tokens')->where('id', $record->id)->delete();

        return (int) $record->user_id;
    }

    public static function revokeAll(int $userId): void
    {
        DB::table('refresh_tokens')->where('user_id', $userId)->delete();
    }
}
