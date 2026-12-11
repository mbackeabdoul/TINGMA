<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $recherche = trim((string) $request->input('recherche', ''));
        $filtre = (string) $request->input('filtre', '');
        $types = ['depot', 'transfert', 'approvisionnement'];

        $requete = Transaction::with(['compteSource.user', 'compteDestination.user']);

        if ($user->role === 'admin') {
            if (in_array($filtre, $types)) {
                $requete->where('type', $filtre);
            }

            if ($recherche !== '') {
                $requete->where(function ($q) use ($recherche) {
                    $q->where('reference', 'like', "%{$recherche}%")
                        ->orWhereHas('compteSource.user', fn ($u) => $u->where('nom_complet', 'like', "%{$recherche}%"))
                        ->orWhereHas('compteDestination.user', fn ($u) => $u->where('nom_complet', 'like', "%{$recherche}%"));
                });
            }

            $operations = $requete->latest('id')
                ->paginate(10)
                ->withQueryString()
                ->through(fn ($t) => [
                    'reference' => $t->reference,
                    'type' => $t->type,
                    'montant' => $t->montant,
                    'date' => $t->created_at,
                    'de' => $t->compteSource->user->nom_complet,
                    'vers' => $t->compteDestination->user->nom_complet,
                ]);

            return Inertia::render('admin/Historique', [
                'operations' => $operations,
                'filtres' => ['recherche' => $recherche, 'filtre' => $filtre],
            ]);
        }

        $compteId = $user->compte->id;

        $requete->where(function ($q) use ($compteId) {
            $q->where('compte_source_id', $compteId)
                ->orWhere('compte_destination_id', $compteId);
        });

        if ($filtre === 'envoye') {
            $requete->where('compte_source_id', $compteId);
        } elseif ($filtre === 'recu') {
            $requete->where('compte_destination_id', $compteId);
        } elseif (in_array($filtre, $types)) {
            $requete->where('type', $filtre);
        }

        if ($recherche !== '') {
            $requete->where(function ($q) use ($recherche, $compteId) {
                $q->where('reference', 'like', "%{$recherche}%")
                    // opérations envoyées : on cherche le nom du destinataire
                    ->orWhere(function ($q2) use ($recherche, $compteId) {
                        $q2->where('compte_source_id', $compteId)
                            ->whereHas('compteDestination.user', fn ($u) => $u->where('nom_complet', 'like', "%{$recherche}%"));
                    })
                    // opérations reçues : on cherche le nom de l'expéditeur
                    ->orWhere(function ($q2) use ($recherche, $compteId) {
                        $q2->where('compte_destination_id', $compteId)
                            ->whereHas('compteSource.user', fn ($u) => $u->where('nom_complet', 'like', "%{$recherche}%"));
                    });
            });
        }

        $operations = $requete->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(function ($t) use ($compteId) {
                $envoye = $t->compte_source_id == $compteId;
                $autre = $envoye ? $t->compteDestination : $t->compteSource;

                return [
                    'reference' => $t->reference,
                    'type' => $t->type,
                    'montant' => $t->montant,
                    'date' => $t->created_at,
                    'sens' => $envoye ? 'envoye' : 'recu',
                    'correspondant' => $autre->user->nom_complet,
                ];
            });

        return Inertia::render('Historique', [
            'operations' => $operations,
            'filtres' => ['recherche' => $recherche, 'filtre' => $filtre],
        ]);
    }
}