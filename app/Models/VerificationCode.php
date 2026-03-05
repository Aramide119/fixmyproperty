<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VerificationCode extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'code',
        'type', // 'login' or 'register'
        'user_type', // 'client' or 'artisan'
        'expires_at',
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Generate a new 6-digit verification code.
     */
    public static function generateCode(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create a new verification code for an email.
     */
    public static function createForEmail(string $email, string $type, string $userType): self
    {
        // Invalidate any existing codes for this email and type
        self::where('email', $email)
            ->where('type', $type)
            ->where('user_type', $userType)
            ->whereNull('verified_at')
            ->delete();

        // Create new code
        return self::create([
            'email' => $email,
            'code' => self::generateCode(),
            'type' => $type,
            'user_type' => $userType,
            'expires_at' => now()->addMinutes(10), // Code expires in 10 minutes
        ]);
    }

    /**
     * Verify the code.
     */
    public static function verify(string $email, string $code, string $type, string $userType): bool
    {
        $verification = self::where('email', $email)
            ->where('code', $code)
            ->where('type', $type)
            ->where('user_type', $userType)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$verification) {
            return false;
        }

        $verification->update(['verified_at' => now()]);
        return true;
    }

    /**
     * Check if code is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at < now();
    }

    /**
     * Check if code is verified.
     */
    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }
}