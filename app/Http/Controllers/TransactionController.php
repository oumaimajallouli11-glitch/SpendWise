<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'type' => 'nullable|in:depense,revenu',
            'domaine' => 'nullable|in:personnel,professionnel',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $query = $request->user()->transactions()
            ->with('categorie');

        if ($request->filled('type')) {
            $query->where(
                'type_transaction',
                $request->type
            );
        }

        if ($request->filled('domaine')) {
            $query->where('domaine', $request->domaine);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_transaction',
                '>=',
                $request->date_debut
            );
        }

        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_transaction',
                '<=',
                $request->date_fin
            );
        }

        $totalRevenus = (clone $query)
            ->where('type_transaction', 'revenu')
            ->sum('montant');

        $totalDepenses = (clone $query)
            ->where('type_transaction', 'depense')
            ->sum('montant');

        $solde = $totalRevenus - $totalDepenses;

        $transactions = $query
            ->orderByDesc('date_transaction')
            ->orderByDesc('id_transaction')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'totalRevenus',
            'totalDepenses',
            'solde'
        ));
    }

    public function create(Request $request)
    {
        $categories = $request->user()->categories()
            ->orderBy('nom_categorie')
            ->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateTransaction($request);

        $request->user()->transactions()->create($data);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction ajoutée avec succès.');
    }

    public function edit(Request $request, $id)
    {
        $transaction = $request->user()->transactions()
            ->findOrFail($id);

        $categories = $request->user()->categories()
            ->orderBy('nom_categorie')
            ->get();

        return view('transactions.edit', compact(
            'transaction',
            'categories'
        ));
    }

    public function update(Request $request, $id)
    {
        $transaction = $request->user()->transactions()
            ->findOrFail($id);

        $data = $this->validateTransaction($request);

        $transaction->update($data);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction modifiée avec succès.');
    }

    public function destroy(Request $request, $id)
    {
        $transaction = $request->user()->transactions()
            ->findOrFail($id);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction supprimée avec succès.');
    }

    private function validateTransaction(Request $request): array
    {
        return $request->validate([
            'montant' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
            ],

            'date_transaction' => 'required|date',

            'type_transaction' => 'required|in:depense,revenu',

            'domaine' => 'required|in:personnel,professionnel',

            'description' => 'nullable|string|max:255',

            'id_categorie' => [
                'required',
                'integer',
                Rule::exists('categories', 'id_categorie')
                    ->where('id_utilisateur', $request->user()->id_utilisateur)
                    ->where('type_categorie', $request->input('type_transaction')),
            ],
        ]);
    }
}
