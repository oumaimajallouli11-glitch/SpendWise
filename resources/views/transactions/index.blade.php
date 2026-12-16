
@extends('layouts.app')

@section('title', 'Gestion des transactions')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h2>Mes transactions</h2>
        <p class="text-muted mb-0">
            Consultez et gérez vos dépenses et vos revenus.
        </p>
    </div>

    <a href="{{ route('transactions.create') }}"
       class="btn btn-spendwise">
        <i class="bi bi-plus-circle"></i>
        Nouvelle transaction
    </a>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card stat-income">
            <i class="bi bi-arrow-down-circle fs-3"></i>
            <p>Total des revenus</p>
            <h3>{{ number_format($totalRevenus, 2, ',', ' ') }} MAD</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-expense">
            <i class="bi bi-arrow-up-circle fs-3"></i>
            <p>Total des dépenses</p>
            <h3>{{ number_format($totalDepenses, 2, ',', ' ') }} MAD</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <i class="bi bi-wallet2 fs-3"></i>
            <p>Solde</p>
            <h3 class="{{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($solde, 2, ',', ' ') }} MAD
            </h3>
        </div>
    </div>

</div>

<div class="content-card mb-4">

    <h4 class="mb-3">
        <i class="bi bi-funnel"></i>
        Filtrer les transactions
    </h4>

    <form action="{{ route('transactions.index') }}" method="GET">

        <div class="row g-3">

            <div class="col-md-3">

                <label for="type" class="form-label">Type</label>

                <select name="type" id="type" class="form-select">

                    <option value="">Tous les types</option>

                    <option value="depense"
                        @selected(request('type') === 'depense')>
                        Dépense
                    </option>

                    <option value="revenu"
                        @selected(request('type') === 'revenu')>
                        Revenu
                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <label for="domaine" class="form-label">Domaine</label>

                <select name="domaine" id="domaine" class="form-select">

                    <option value="">Tous les domaines</option>

                    <option value="personnel"
                        @selected(request('domaine') === 'personnel')>
                        Personnel
                    </option>

                    <option value="professionnel"
                        @selected(request('domaine') === 'professionnel')>
                        Professionnel
                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <label for="date_debut" class="form-label">
                    Date de début
                </label>

                <input type="date"
                       name="date_debut"
                       id="date_debut"
                       class="form-control"
                       value="{{ request('date_debut') }}">

            </div>

            <div class="col-md-3">

                <label for="date_fin" class="form-label">
                    Date de fin
                </label>

                <input type="date"
                       name="date_fin"
                       id="date_fin"
                       class="form-control"
                       value="{{ request('date_fin') }}">

            </div>

        </div>

        <div class="d-flex gap-2 flex-wrap mt-3">

            <button type="submit" class="btn btn-spendwise">
                <i class="bi bi-search"></i>
                Filtrer
            </button>

            <a href="{{ route('transactions.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise"></i>
                Réinitialiser
            </a>

        </div>

    </form>

</div>

<div class="content-card">

    <h4 class="mb-4">Liste des transactions</h4>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Domaine</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transactions as $transaction)

                    <tr>

                        <td>
                            {{ $transaction->date_transaction->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $transaction->categorie->nom_categorie }}
                        </td>

                        <td>
                            @if($transaction->type_transaction === 'revenu')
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
                            {{ ucfirst($transaction->domaine) }}
                        </td>

                        <td>
                            {{ $transaction->description ?? '—' }}
                        </td>

                        <td class="fw-bold {{ $transaction->type_transaction === 'revenu' ? 'text-success' : 'text-danger' }}">

                            {{ $transaction->type_transaction === 'revenu' ? '+' : '-' }}

                            {{ number_format($transaction->montant, 2, ',', ' ') }} MAD

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('transactions.edit', $transaction->id_transaction) }}"
                                   class="btn btn-outline-primary btn-sm"
                                   title="Modifier">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('transactions.destroy', $transaction->id_transaction) }}"
                                      method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette transaction ?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Supprimer">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">

                            <i class="bi bi-arrow-left-right fs-1"></i>

                            <p class="mt-3">
                                Aucune transaction trouvée.
                            </p>

                            <a href="{{ route('transactions.create') }}"
                               class="btn btn-spendwise">
                                Ajouter une transaction
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
