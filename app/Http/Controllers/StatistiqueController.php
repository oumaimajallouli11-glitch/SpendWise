<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'annee' => 'nullable|integer|min:2000|max:2100',
        ]);

        $user = $request->user();

        $annee = (int) ($request->input('annee') ?? now()->year);

        $query = $user->transactions()
            ->whereYear('date_transaction', $annee);

        $totalRevenus = (clone $query)
            ->where('type_transaction', 'revenu')
            ->sum('montant');

        $totalDepenses = (clone $query)
            ->where('type_transaction', 'depense')
            ->sum('montant');

        $solde = $totalRevenus - $totalDepenses;

        // Dépenses par catégorie

        $depensesCategories = (clone $query)
            ->where('type_transaction', 'depense')
            ->with('categorie')
            ->get()
            ->groupBy('id_categorie');

        $categories = [];
        $montantsCategories = [];

        foreach ($depensesCategories as $groupe) {
            $categories[] = $groupe->first()->categorie->nom_categorie;
            $montantsCategories[] = (float) $groupe->sum('montant');
        }

        // Evolution mensuelle

        $revenusMensuels = [];
        $depensesMensuelles = [];

        for ($mois = 1; $mois <= 12; $mois++) {

            $revenusMensuels[] = (float) (clone $query)
                ->whereMonth('date_transaction', $mois)
                ->where('type_transaction', 'revenu')
                ->sum('montant');

            $depensesMensuelles[] = (float) (clone $query)
                ->whereMonth('date_transaction', $mois)
                ->where('type_transaction', 'depense')
                ->sum('montant');
        }

        // Comparaison par domaine

        $domaines = ['personnel', 'professionnel'];

        $revenusDomaines = [];
        $depensesDomaines = [];

        foreach ($domaines as $domaine) {

            $revenusDomaines[] = (float) (clone $query)
                ->where('domaine', $domaine)
                ->where('type_transaction', 'revenu')
                ->sum('montant');

            $depensesDomaines[] = (float) (clone $query)
                ->where('domaine', $domaine)
                ->where('type_transaction', 'depense')
                ->sum('montant');
        }

        return view('statistiques.index', compact(
            'annee',
            'totalRevenus',
            'totalDepenses',
            'solde',
            'categories',
            'montantsCategories',
            'revenusMensuels',
            'depensesMensuelles',
            'domaines',
            'revenusDomaines',
            'depensesDomaines'
        ));
    }
}
