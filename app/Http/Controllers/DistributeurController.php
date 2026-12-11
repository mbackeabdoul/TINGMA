<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Transaction;
use App\Models\User;
use App\Support\QrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class DistributeurController extends Controller
{
    public function accueil()
    {
        return Inertia::render('distributeur/Accueil', [
            'solde' => Auth::user()->compte->solde,
        ]);
    }

    public function depot()
    {
        return Inertia::render('distributeur/Depot', [
            'solde' => Auth::user()->compte->solde,
        ]);
    }

    public function enregistrerDepot(Request $request)
    {
        $request->validate([
            'telephone' => ['nullable', 'required_without:qr_token', 'regex:/^\+2217\d{8}$/'],
            'qr_token' => ['nullable', 'string'],
            'montant' => ['required', 'integer', 'min:1'],
        ], [
            'telephone.required_without' => 'Numéro de téléphone invalide.',
            'telephone.regex' => 'Numéro de téléphone invalide.',
            'montant.required' => 'Entrez un montant valide.',
            'montant.integer' => 'Entrez un montant valide.',
            'montant.min' => 'Entrez un montant valide.',
        ]);

        $montant = (int) $request->montant;

        DB::transaction(function () use ($request, $montant) {
            if ($request->filled('qr_token')) {
                $client = QrToken::lire($request->qr_token);

                if (!$client) {
                    throw ValidationException::withMessages([
                        'telephone' => 'QR code invalide ou expiré.',
                    ]);
                }
            } else {
                $client = User::where('telephone', $request->telephone)->first();

                if (!$client) {
                    throw ValidationException::withMessages([
                        'telephone' => 'Destinataire introuvable.',
                    ]);
                }
            }

            if ($client->role !== 'client') {
                throw ValidationException::withMessages([
                    'telephone' => 'Opération non autorisée.',
                ]);
            }

            $compteSource = Compte::where('user_id', Auth::id())->lockForUpdate()->first();
            $compteDestination = Compte::where('user_id', $client->id)->lockForUpdate()->first();

            if ($montant > $compteSource->solde) {
                throw ValidationException::withMessages([
                    'montant' => 'Solde insuffisant.',
                ]);
            }

            $compteSource->decrement('solde', $montant);
            $compteDestination->increment('solde', $montant);

            $numero = Transaction::whereDate('created_at', today())->count() + 1;
            $reference = 'TX-' . now()->format('Ymd') . str_pad($numero, 4, '0', STR_PAD_LEFT);

            Transaction::create([
                'reference' => $reference,
                'type' => 'depot',
                'montant' => $montant,
                'compte_source_id' => $compteSource->id,
                'compte_destination_id' => $compteDestination->id,
            ]);
        });

        return back();
    }
}