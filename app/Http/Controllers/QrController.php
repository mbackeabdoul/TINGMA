<?php

namespace App\Http\Controllers;

use App\Support\QrToken;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\Request;
class QrController extends Controller
{
    public function afficher()
    {
        return Inertia::render('MonQr', [
            'jeton' => QrToken::generer(Auth::user()),
            'secondes' => QrToken::DUREE,
        ]);
    }

    public function resoudre(Request $request)
{
    $request->validate(['contenu' => ['required', 'string', 'max:2000']]);

    $contenu = (string) $request->contenu;

    if (!str_starts_with($contenu, 'tingma:')) {
        return response()->json(['message' => 'QR code invalide.'], 422);
    }

    $destinataire = QrToken::lire(substr($contenu, 7));

    if (!$destinataire) {
        return response()->json(['message' => 'QR code invalide ou expiré.'], 422);
    }
    if ($destinataire->id == Auth::id()) {
        return response()->json(['message' => 'Vous ne pouvez pas vous envoyer de l\'argent.'], 422);
    }

    return response()->json([
        'nom' => $destinataire->nom_complet,
        'role' => $destinataire->role,
        'ticket' => QrToken::generer($destinataire, 300),
    ]);
}
}