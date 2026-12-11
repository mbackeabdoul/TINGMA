<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class QrToken
{
    const DUREE = 60;

    public static function generer(User $user, int $duree = self::DUREE): string
    {
        return Crypt::encryptString(json_encode([
            'u' => $user->id,
            'e' => now()->addSeconds($duree)->timestamp,
        ]));
    }

    public static function lire(string $jeton): ?User
    {
        try {
            $donnees = json_decode(Crypt::decryptString($jeton), true);
        } catch (DecryptException $e) {
            return null;
        }

        if (!is_array($donnees) || ($donnees['e'] ?? 0) < now()->timestamp - 5) {
            return null;
        }

        return User::find($donnees['u'] ?? 0);
    }
}