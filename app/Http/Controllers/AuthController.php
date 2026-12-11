<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConnexionRequest;
use App\Http\Requests\InscriptionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function inscription(InscriptionRequest $request)
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'nom_complet' => $request->nom_complet,
                'telephone' => $request->telephone,
                'password' => $request->pin,
            ]);
            $user->compte()->create(['solde' => 0]);

            return $user;
        });

        Auth::login($user);

        return redirect('/client/accueil');
    }

   public function connexion(ConnexionRequest $request)
{
    $ok = Auth::attempt([
        'telephone' => $request->telephone,
        'password' => $request->pin,
    ]);

    logger('tentative', [
        'ok' => $ok,
        'session' => session()->getId()
    ]);

    if (!$ok) {
        return back()->withErrors([
            'telephone' => 'Numéro ou code PIN incorrect.'
        ]);
    }

    $request->session()->regenerate();

    $destinations = [
        'admin' => '/admin/accueil',
        'distributeur' => '/distributeur/accueil',
        'client' => '/client/accueil',
    ];

    logger('connexion réussie', [
        'user_id' => Auth::id(),
        'session' => $request->session()->getId(),
    ]);

    return redirect($destinations[Auth::user()->role]);
}

    public function deconnexion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}