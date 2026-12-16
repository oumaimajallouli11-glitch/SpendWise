
@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<div class="mb-4">
    <h2>Bienvenue, {{ auth()->user()->prenom }} !</h2>
    <p class="text-muted">
        Voici un aperçu de votre situation financière.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-income">
            <i class="bi bi-arrow-down-circle fs-3"></i>
            <p>Revenus totaux</p>
            <h3>{{ number_format($totalRevenus, 2, ',', ' ') }} MAD</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-expense">
            <i class="bi bi-arrow-up-circle fs-3"></i>
            <p>Dépenses totales</p>
            <h3>{{ number_format($totalDepenses, 2, ',', ' ') }} MAD</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <i class="bi bi-wallet2 fs-3"></i>
            <p>Solde actuel</p>
            <h3 class="{{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($solde, 2, ',', ' ') }} MAD
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <i class="bi bi-arrow-left-right fs-3"></i>
            <p>Transactions</p>
            <h3>{{ $nombreTransactions }}</h3>
            <small>{{ $nombreCategories }} catégories</small>
        </div>
    </div>

</div>

<div class="content-card mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            <i class="bi bi-piggy-bank"></i>
            Budget du mois
        </h4>

        <a href="{{ route('budgets.index') }}"
           class="btn btn-outline-success btn-sm">
            Gérer mon budget
        </a>
    </div>

    @if($budget)

        <div class="row g-3 mb-3">

            <div class="col-md-4">
                <p class="text-muted">Budget fixé</p>
                <h5>
                    {{ number_format($budget->montant_budget, 2, ',', ' ') }} MAD
                </h5>
            </div>

            <div class="col-md-4">
                <p class="text-muted">Dépenses du mois</p>
                <h5 class="text-danger">
                    {{ number_format($depensesMois, 2, ',', ' ') }} MAD
                </h5>
            </div>

            <div class="col-md-4">
                <p class="text-muted">Budget restant</p>
                <h5 class="{{ $budgetRestant >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($budgetRestant, 2, ',', ' ') }} MAD
                </h5>
            </div>

        </div>

        <div class="progress mb-2" style="height: 22px;">

    <div class="progress-bar
        {{ $pourcentageBudget > 100 ? 'bg-danger' :
            ($pourcentageBudget >= 80 ? 'bg-warning text-dark' : 'bg-success') }}"
        @style(['width: ' . min($pourcentageBudget, 100) . '%'])>

        {{ number_format($pourcentageBudget, 2, ',', ' ') }} %

    </div>

</div>

        @if($pourcentageBudget > 100)

            <div class="alert alert-danger mt-3 mb-0">
                <i class="bi bi-exclamation-triangle"></i>
                Attention ! Vous avez dépassé votre budget mensuel.
            </div>

        @elseif($pourcentageBudget >= 80)

            <div class="alert alert-warning mt-3 mb-0">
                Vous approchez de la limite de votre budget.
            </div>

        @else

            <div class="alert alert-success mt-3 mb-0">
                Votre budget est respecté.
            </div>

        @endif

    @else

        <div class="alert alert-info mb-0">
            Aucun budget défini pour ce mois.

            <a href="{{ route('budgets.index') }}">
                Définir un budget
            </a>
        </div>

    @endif

</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Dernières transactions</h4>

        <a href="{{ route('transactions.create') }}"
           class="btn btn-spendwise">
            <i class="bi bi-plus-lg"></i>
            Ajouter
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Domaine</th>
                    <th>Montant</th>
                </tr>
            </thead>

            <tbody>

                @forelse($dernieresTransactions as $transaction)

                    <tr>
                        <td>
                            {{ $transaction->date_transaction->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $transaction->categorie->nom_categorie }}
                        </td>

                        <td>
                            @if($transaction->type_transaction === 'revenu')
                                <span class="badge bg-success">Revenu</span>
                            @else
                                <span class="badge bg-danger">Dépense</span>
                            @endif
                        </td>

                        <td>
                            {{ ucfirst($transaction->domaine) }}
                        </td>

                        <td class="{{ $transaction->type_transaction === 'revenu'
                            ? 'text-success' : 'text-danger' }} fw-bold">

                            {{ $transaction->type_transaction === 'revenu' ? '+' : '-' }}

                            {{ number_format($transaction->montant, 2, ',', ' ') }} MAD

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Aucune transaction enregistrée.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-center mt-3">
        <a href="{{ route('transactions.index') }}"
           class="btn btn-outline-secondary">
            Voir toutes les transactions
        </a>
    </div>

</div>

@endsection
