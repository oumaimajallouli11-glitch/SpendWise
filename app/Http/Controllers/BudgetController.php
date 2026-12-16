<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'mois' => 'nullable|integer|min:1|max:12',
            'annee' => 'nullable|integer|min:2000|max:2100',
        ]);

        $user = $request->user();

        $mois = (int) $request->input('mois', now()->month);

        $annee = (int) $request->input('annee', now()->year);

        $budget = $user->budgets()
            ->where('mois', $mois)
            ->where('annee', $annee)
            ->first();

        $totalDepenses = $user->transactions()
            ->where('type_transaction', 'depense')
            ->whereMonth('date_transaction', $mois)
            ->whereYear('date_transaction', $annee)
            ->sum('montant');

        $budgetRestant = $budget
            ? $budget->montant_budget - $totalDepenses
            : 0;

        $pourcentage = $budget
            ? round(($totalDepenses / $budget->montant_budget) * 100, 2)
            : 0;

        $historique = $user->budgets()
            ->orderByDesc('annee')
            ->orderByDesc('mois')
            ->get();

        foreach ($historique as $element) {

            $element->total_depenses = $user->transactions()
                ->where('type_transaction', 'depense')
                ->whereMonth('date_transaction', $element->mois)
                ->whereYear('date_transaction', $element->annee)
                ->sum('montant');

            $element->restant = $element->montant_budget
                - $element->total_depenses;

            $element->pourcentage = round(
                ($element->total_depenses / $element->montant_budget) * 100,
                2
            );
        }

        return view('budgets.index', compact(
            'budget',
            'mois',
            'annee',
            'totalDepenses',
            'budgetRestant',
            'pourcentage',
            'historique'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'montant_budget' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
            ],

            'mois' => 'required|integer|min:1|max:12',

            'annee' => 'required|integer|min:2000|max:2100',
        ]);

        $request->user()->budgets()->updateOrCreate(
            [
                'mois' => $data['mois'],
                'annee' => $data['annee'],
            ],
            [
                'montant_budget' => $data['montant_budget'],
            ]
        );

        return redirect()->route('budgets.index', [
            'mois' => $data['mois'],
            'annee' => $data['annee'],
        ])->with('success', 'Budget enregistré avec succès.');
    }
}
