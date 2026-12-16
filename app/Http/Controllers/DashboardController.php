<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalRevenus = $user->transactions()
            ->where('type_transaction', 'revenu')
            ->sum('montant');

        $totalDepenses = $user->transactions()
            ->where('type_transaction', 'depense')
            ->sum('montant');

        $solde = $totalRevenus - $totalDepenses;

        $nombreTransactions = $user->transactions()->count();

        $nombreCategories = $user->categories()->count();

        $dernieresTransactions = $user->transactions()
            ->with('categorie')
            ->orderByDesc('date_transaction')
            ->orderByDesc('id_transaction')
            ->limit(5)
            ->get();

        $mois = now()->month;
        $annee = now()->year;

        $budget = $user->budgets()
            ->where('mois', $mois)
            ->where('annee', $annee)
            ->first();

        $depensesMois = $user->transactions()
            ->where('type_transaction', 'depense')
            ->whereMonth('date_transaction', $mois)
            ->whereYear('date_transaction', $annee)
            ->sum('montant');

        $budgetRestant = $budget
            ? $budget->montant_budget - $depensesMois
            : 0;

        $pourcentageBudget = $budget
            ? round(($depensesMois / $budget->montant_budget) * 100, 2)
            : 0;

        return view('dashboard', compact(
            'totalRevenus',
            'totalDepenses',
            'solde',
            'nombreTransactions',
            'nombreCategories',
            'dernieresTransactions',
            'budget',
            'depensesMois',
            'budgetRestant',
            'pourcentageBudget'
        ));
    }
}
