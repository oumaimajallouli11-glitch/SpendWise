
@extends('layouts.app')

@section('title', 'Nouvelle catégorie')

@section('content')

<div class="mb-4">
    <h2>Ajouter une catégorie</h2>
    <p class="text-muted">
        Créez une catégorie pour organiser vos transactions.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('categories.store') }}" method="POST">

        @csrf

        <div class="mb-4">

            <label for="nom_categorie" class="form-label">
                Nom de la catégorie
            </label>

            <input type="text"
                   id="nom_categorie"
                   name="nom_categorie"
                   class="form-control"
                   placeholder="Exemple : Transport"
                   value="{{ old('nom_categorie') }}"
                   maxlength="50"
                   required>

        </div>

        <div class="mb-4">

            <label for="type_categorie" class="form-label">
                Type de catégorie
            </label>

            <select id="type_categorie"
                    name="type_categorie"
                    class="form-select"
                    required>

                <option value="">Choisir un type</option>

                <option value="depense"
                    @selected(old('type_categorie') === 'depense')>
                    Dépense
                </option>

                <option value="revenu"
                    @selected(old('type_categorie') === 'revenu')>
                    Revenu
                </option>

            </select>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button type="submit" class="btn btn-spendwise">
                <i class="bi bi-check-circle"></i>
                Enregistrer
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left"></i>
                Annuler

            </a>

        </div>

    </form>

</div>

@endsection
