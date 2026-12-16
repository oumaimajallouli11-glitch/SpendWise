
@extends('layouts.app')

@section('title', 'Gestion des catégories')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h2>Mes catégories</h2>
        <p class="text-muted mb-0">
            Organisez vos dépenses et vos revenus.
        </p>
    </div>

    <a href="{{ route('categories.create') }}"
       class="btn btn-spendwise">
        <i class="bi bi-plus-circle"></i>
        Nouvelle catégorie
    </a>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <i class="bi bi-tags fs-3"></i>
            <p>Total des catégories</p>
            <h3>{{ $categories->count() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-income">
            <i class="bi bi-arrow-down-circle fs-3"></i>
            <p>Catégories de revenus</p>
            <h3>
                {{ $categories->where('type_categorie', 'revenu')->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-expense">
            <i class="bi bi-arrow-up-circle fs-3"></i>
            <p>Catégories de dépenses</p>
            <h3>
                {{ $categories->where('type_categorie', 'depense')->count() }}
            </h3>
        </div>
    </div>

</div>

<div class="content-card">

    <h4 class="mb-4">Liste des catégories</h4>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Nom de la catégorie</th>
                    <th>Type</th>
                    <th>Transactions</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $categorie)

                    <tr>

                        <td>
                            <i class="bi bi-tag me-2"></i>
                            {{ $categorie->nom_categorie }}
                        </td>

                        <td>
                            @if($categorie->type_categorie === 'revenu')

                                <span class="badge bg-success">
                                    Revenu
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Dépense
                                </span>

                            @endif
                        </td>

                        <td>
                            {{ $categorie->transactions_count }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('categories.edit', $categorie->id_categorie) }}"
                                   class="btn btn-outline-primary btn-sm"
                                   title="Modifier">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('categories.destroy', $categorie->id_categorie) }}"
                                      method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Supprimer"
                                            @disabled($categorie->transactions_count > 0)>

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4"
                            class="text-center text-muted py-5">

                            <i class="bi bi-tags fs-1"></i>

                            <p class="mt-3">
                                Aucune catégorie enregistrée.
                            </p>

                            <a href="{{ route('categories.create') }}"
                               class="btn btn-spendwise">
                                Ajouter une catégorie
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
