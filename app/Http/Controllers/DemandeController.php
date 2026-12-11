<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Demande;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class DemandeController extends Controller
{
   public function index(Request $request)
{
    $moi = Auth::user();
    $rechercheRecues = trim((string) $request->input('recherche_recues', ''));
    $statutMes = (string) $request->input('filtre_mes', '');

    $demandesRecues = Demande::where('statut', 'en_attente')
        ->whereHas('demandeur', fn ($q) => $q->where('cree_par', $moi->id))
        ->when($rechercheRecues !== '', fn ($q) => $q->whereHas(
            'demandeur',
            fn ($u) => $u->where('nom_complet', 'like', "%{$rechercheRecues}%")
        ))
        ->with('demandeur')
        ->latest('id')
        ->paginate(10, ['*'], 'page_recues')
        ->withQueryString()
        ->through(fn ($d) => [
            'id' => $d->id,
            'montant' => $d->montant,
            'demandeur' => $d->demandeur->nom_complet,
            'date' => $d->created_at,
        ]);

    $mesDemandes = Demande::where('demandeur_id', $moi->id)
        ->when(in_array($statutMes, ['en_attente', 'acceptee']), fn ($q) => $q->where('statut', $statutMes))
        ->latest('id')
        ->paginate(10, ['*'], 'page_mes')
        ->withQueryString()
        ->through(fn ($d) => [
            'id' => $d->id,
            'montant' => $d->montant,
            'statut' => $d->statut,
            'date' => $d->created_at,
        ]);

    return Inertia::render('Demandes', [
        'solde' => $moi->compte->solde,
        'peutDemander' => $moi->cree_par !== null,
        'mesDemandes' => $mesDemandes,
        'demandesRecues' => $demandesRecues,
        'filtres' => ['recherche_recues' => $rechercheRecues, 'filtre_mes' => $statutMes],
    ]);
}

    public function store(Request $request)
    {
        if (Auth::user()->cree_par === null) {
            abort(403, 'Opération non autorisée.');
        }

        $request->validate([
            'montant' => ['required', 'integer', 'min:1'],
        ], [
            'montant.required' => 'Entrez un montant valide.',
            'montant.integer' => 'Entrez un montant valide.',
            'montant.min' => 'Entrez un montant valide.',
        ]);

        Demande::create([
            'demandeur_id' => Auth::id(),
            'montant' => (int) $request->montant,
        ]);

        return back();
    }

    public function accepter(Demande $demande)
    {
        DB::transaction(function () use ($demande) {
            $demande = Demande::lockForUpdate()->find($demande->id);
            $demandeur = User::find($demande->demandeur_id);

            if ($demandeur->cree_par != Auth::id()) {
                abort(403, 'Opération non autorisée.');
            }
            if ($demande->statut !== 'en_attente') {
                throw ValidationException::withMessages(['montant' => 'Cette demande a déjà été traitée.']);
            }

            $comptes = Compte::whereIn('user_id', [Auth::id(), $demandeur->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $source = $comptes->firstWhere('user_id', Auth::id());
            $destination = $comptes->firstWhere('user_id', $demandeur->id);

            if ($demande->montant > $source->solde) {
                throw ValidationException::withMessages(['montant' => 'Solde insuffisant.']);
            }

            $source->decrement('solde', $demande->montant);
            $destination->increment('solde', $demande->montant);

            $numero = Transaction::whereDate('created_at', today())->count() + 1;
            $reference = 'TX-' . now()->format('Ymd') . str_pad($numero, 4, '0', STR_PAD_LEFT);

            Transaction::create([
                'reference' => $reference,
                'type' => 'approvisionnement',
                'montant' => $demande->montant,
                'compte_source_id' => $source->id,
                'compte_destination_id' => $destination->id,
            ]);

            $demande->update(['statut' => 'acceptee']);
        });

        return back();
    }
}