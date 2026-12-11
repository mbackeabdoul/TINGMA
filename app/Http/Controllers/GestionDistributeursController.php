<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class GestionDistributeursController extends Controller
{
 public function index(Request $request)
{
    $recherche = trim((string) $request->input('recherche', ''));
    $quartier = (string) $request->input('filtre', '');

    $requete = User::where('role', 'distributeur');

    if (Auth::user()->role !== 'admin') {
        $requete->where('cree_par', Auth::id());
    }

    $quartiers = (clone $requete)
        ->whereNotNull('quartier')
        ->where('quartier', '!=', '')
        ->distinct()
        ->orderBy('quartier')
        ->pluck('quartier');

    $distributeurs = $requete
        ->with('compte')
        ->when($recherche !== '', function ($query) use ($recherche) {
            $query->where(function ($q) use ($recherche) {
                $q->where('nom_complet', 'like', "%{$recherche}%")
                    ->orWhere('telephone', 'like', "%{$recherche}%")
                    ->orWhere('nom_point_de_vente', 'like', "%{$recherche}%");
            });
        })
        ->when($quartier !== '', fn ($query) => $query->where('quartier', $quartier))
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString()
        ->through(fn ($u) => [
            'id' => $u->id,
            'nom_complet' => $u->nom_complet,
            'telephone' => $u->telephone,
            'nom_point_de_vente' => $u->nom_point_de_vente,
            'quartier' => $u->quartier,
            'solde' => $u->compte->solde,
        ]);

        return Inertia::render('Distributeurs', [
            'solde' => Auth::user()->compte->solde,
            'distributeurs' => $distributeurs,
            'quartiers' => $quartiers,
            'filtres' => ['recherche' => $recherche, 'filtre' => $quartier],
        ]);


    // return Inertia::render('Distributeurs', [
    //     'solde' => Auth::user()->compte->solde,
    //     'distributeurs' => $distributeurs,
    //     'filtres' => [
    //         'recherche' => $recherche,
    //     ],
    // ]);

        // return Inertia::render('distributeurs', [
        // 'solde' => Auth::user()->compte->solde,
        // 'distributeurs' => $distributeurs,
        // ]);
        }

    public function creer(Request $request)
    {
        $request->merge(['telephone' => str_replace(' ', '', (string) $request->telephone)]);

        $request->validate([
            'nom_complet' => ['required', 'min:3'],
            'telephone' => ['required', 'regex:/^\+2217\d{8}$/', 'unique:users,telephone'],
            'pin' => ['required', 'digits:4'],
            'nom_point_de_vente' => ['required'],
            'quartier' => ['nullable'],
        ],
         [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'nom_complet.min' => 'Le nom complet doit contenir au moins 3 caractères.',
            'telephone.required' => 'Numéro de téléphone invalide.',
            'telephone.regex' => 'Numéro de téléphone invalide.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
            'pin.required' => 'Le PIN doit contenir 4 chiffres.',
            'pin.digits' => 'Le PIN doit contenir 4 chiffres.',
            'nom_point_de_vente.required' => 'Le point de vente est obligatoire.',
        ]);

        DB::transaction(function () use ($request) {
            $user = new User([
                'nom_complet' => $request->nom_complet,
                'telephone' => $request->telephone,
                'password' => $request->pin,
            ]);
            $user->role = 'distributeur';
            $user->nom_point_de_vente = $request->nom_point_de_vente;
            $user->quartier = $request->quartier;
            $user->cree_par = Auth::id();
            $user->save();
            $user->compte()->create(['solde' => 0]);
        });

        return back();
    }

    public function envoyer(Request $request, User $distributeur)
    {
        if ($distributeur->role !== 'distributeur' || $distributeur->cree_par != Auth::id()) {
            abort(403, 'Opération non autorisée.');
        }

        $request->validate([
            'montant' => ['required', 'integer', 'min:1'],
        ], [
            'montant.required' => 'Entrez un montant valide.',
            'montant.integer' => 'Entrez un montant valide.',
            'montant.min' => 'Entrez un montant valide.',
        ]);

        $montant = (int) $request->montant;
        DB::transaction(function () use ($distributeur, $montant) {
            $comptes = Compte::whereIn('user_id', [Auth::id(), $distributeur->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $source = $comptes->firstWhere('user_id', Auth::id());
            $destination = $comptes->firstWhere('user_id', $distributeur->id);

            if ($montant > $source->solde) {
                throw ValidationException::withMessages(['montant' => 'Solde insuffisant.']);
            }

            $source->decrement('solde', $montant);
            $destination->increment('solde', $montant);

            $numero = Transaction::whereDate('created_at', today())->count() + 1;
            $reference = 'TX-' . now()->format('Ymd') . str_pad($numero, 4, '0', STR_PAD_LEFT);

            Transaction::create([
                'reference' => $reference,
                'type' => 'approvisionnement',
                'montant' => $montant,
                'compte_source_id' => $source->id,
                'compte_destination_id' => $destination->id,
            ]);
        });

        return back();
    }
}