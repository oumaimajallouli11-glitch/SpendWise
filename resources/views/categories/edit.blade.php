
@extends('layouts.app')

@section('title', 'Modifier une catégorie')

@section('content')

<div class="mb-4">
    <h2>Modifier une catégorie</h2>
    <p class="text-muted">
        Modifiez les informations de votre catégorie.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('categories.update', $categorie->id_categorie) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label for="nom_categorie" class="form-label">
                Nom de la catégorie
            </label>

            <input type="text"
                   id="nom_categorie"
                   name="nom_categorie"
                   class="form-control"
                   value="{{ old('nom_categorie', $categorie->nom_categorie) }}"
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

                <option value="depense"
                    @selected(old('type_categorie', $categorie->type_categorie) === 'depense')>
                    Dépense
                </option>

                <option value="revenu"
                    @selected(old('type_categorie', $categorie->type_categorie) === 'revenu')>
                    Revenu
                </option>

            </select>

            @if($categorie->transactions()->exists())

                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle"></i>
                    Cette catégorie contient des transactions.
                    Son type ne peut pas être modifié.
                </div>

            @endif

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button type="submit" class="btn btn-spendwise">
                <i class="bi bi-check-circle"></i>
                Enregistrer les modifications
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
