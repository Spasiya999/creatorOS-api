<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class AuthService
{
    public function findOrCreateFromGoogle(SocialiteUser $googleUser): User
    {
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id'  => $googleUser->getId(),
                'avatar_url' => $googleUser->getAvatar(),
                'name'       => $googleUser->getName() ?? $user->name,
            ]);

            return $user->fresh();
        }

        return User::create([
            'name'              => $googleUser->getName(),
            'email'             => $googleUser->getEmail(),
            'google_id'         => $googleUser->getId(),
            'avatar_url'        => $googleUser->getAvatar(),
            'email_verified_at' => now(),
        ]);
    }

    public function issueToken(User $user): string
    {
        // Revoke all previous tokens before issuing a new one
        $user->tokens()->delete();

        return $user->createToken('auth_token')->plainTextToken;
    }
}
