<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index(Request $request)
    {
        $categories = $request->user()->categories()
            ->withCount('transactions')
            ->orderBy('nom_categorie')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_categorie' => 'required|string|max:50',
            'type_categorie' => 'required|in:depense,revenu',
        ]);

        $request->user()->categories()->create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function edit(Request $request, $id)
    {
        $categorie = $request->user()->categories()
            ->findOrFail($id);

        return view('categories.edit', compact('categorie'));
    }

    public function update(Request $request, $id)
    {
        $categorie = $request->user()->categories()
            ->findOrFail($id);

        $data = $request->validate([
            'nom_categorie' => 'required|string|max:50',
            'type_categorie' => 'required|in:depense,revenu',
        ]);

        if (
            $categorie->transactions()->exists() &&
            $categorie->type_categorie !== $data['type_categorie']
        ) {
            return back()->withErrors([
                'type_categorie' => 'Impossible de modifier le type d’une catégorie utilisée.',
            ])->withInput();
        }

        $categorie->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Request $request, $id)
    {
        $categorie = $request->user()->categories()
            ->findOrFail($id);

        if ($categorie->transactions()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer une catégorie utilisée par des transactions.'
            );
        }

        $categorie->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
