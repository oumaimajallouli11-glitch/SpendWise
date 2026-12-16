
@extends('layouts.app')

@section('title', 'Gestion des budgets')

@section('content')

<div class="mb-4">
    <h2>Mes budgets mensuels</h2>
    <p class="text-muted">
        Définissez vos limites de dépenses et contrôlez votre budget.
    </p>
</div>

<div class="content-card mb-4">

    <h4 class="mb-3">
        <i class="bi bi-calendar-month"></i>
        Sélectionner une période
    </h4>

    <form action="{{ route('budgets.index') }}" method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-md-5">

                <label for="mois" class="form-label">Mois</label>

                <select name="mois" id="mois" class="form-select">

                    @foreach([
                        1 => 'Janvier',
                        2 => 'Février',
                        3 => 'Mars',
                        4 => 'Avril',
                        5 => 'Mai',
                        6 => 'Juin',
                        7 => 'Juillet',
                        8 => 'Août',
                        9 => 'Septembre',
                        10 => 'Octobre',
                        11 => 'Novembre',
                        12 => 'Décembre'
                    ] as $numero => $nom)

                        <option value="{{ $numero }}"
                            @selected($mois == $numero)>
                            {{ $nom }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-5">

                <label for="annee" class="form-label">Année</label>

                <input type="number"
                       name="annee"
                       id="annee"
                       class="form-control"
                       value="{{ $annee }}"
                       min="2000"
                       max="2100"
                       required>

            </div>

            <div class="col-md-2">

                <button type="submit" class="btn btn-spendwise w-100">
                    Afficher
                </button>

            </div>

        </div>

    </form>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">

            <i class="bi bi-piggy-bank fs-3"></i>
            <p>Budget mensuel</p>

            <h3>
                {{ number_format($budget?->montant_budget ?? 0, 2, ',', ' ') }} MAD
            </h3>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-expense">

            <i class="bi bi-arrow-up-circle fs-3"></i>
            <p>Dépenses du mois</p>

            <h3>
                {{ number_format($totalDepenses, 2, ',', ' ') }} MAD
            </h3>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">

            <i class="bi bi-wallet2 fs-3"></i>
            <p>Budget restant</p>

            <h3 class="{{ $budgetRestant >= 0 ? 'text-success' : 'text-danger' }}">
                @if($budget)
                    {{ number_format($budgetRestant, 2, ',', ' ') }} MAD
                @else
                    —
                @endif
            </h3>

        </div>
    </div>

</div>

<div class="content-card mb-4">

    <h4 class="mb-4">Suivi du budget</h4>

    @if($budget)

        <div class="d-flex justify-content-between mb-2">

            <span>Pourcentage utilisé</span>

            <strong>{{ $pourcentage }} %</strong>

        </div>

        <div class="progress mb-3" style="height: 25px;">

            <div class="progress-bar
                {{ $pourcentage > 100 ? 'bg-danger' :
                  ($pourcentage >= 80 ? 'bg-warning text-dark' : 'bg-success') }}"

                @style(['width: ' . min($pourcentage, 100) . '%'])>

                {{ $pourcentage }} %

            </div>

        </div>

        @if($pourcentage > 100)

            <div class="alert alert-danger mb-0">

                <i class="bi bi-exclamation-triangle"></i>

                Attention ! Votre budget est dépassé de
                <strong>
                    {{ number_format(abs($budgetRestant), 2, ',', ' ') }} MAD.
                </strong>

            </div>

        @elseif($pourcentage >= 80)

            <div class="alert alert-warning mb-0">
                Vous approchez de la limite de votre budget.
            </div>

        @else

            <div class="alert alert-success mb-0">

                <i class="bi bi-check-circle"></i>
                Votre budget est respecté.

            </div>

        @endif

    @else

        <div class="alert alert-info mb-0">
            Aucun budget défini pour cette période.
        </div>

    @endif

</div>

<div class="content-card mb-4">

    <h4 class="mb-4">

        {{ $budget ? 'Modifier le budget' : 'Définir un budget' }}

    </h4>

    <form action="{{ route('budgets.store') }}" method="POST">

        @csrf

        <input type="hidden" name="mois" value="{{ $mois }}">

        <input type="hidden" name="annee" value="{{ $annee }}">

        <div class="mb-3">

            <label for="montant_budget" class="form-label">
                Montant du budget mensuel
            </label>

            <div class="input-group">

                <input type="number"
                       name="montant_budget"
                       id="montant_budget"
                       class="form-control"
                       min="0.01"
                       max="9999999999.99"
                       step="0.01"
                       placeholder="Exemple : 5000"
                       value="{{ old('montant_budget', $budget?->montant_budget) }}"
                       required>

                <span class="input-group-text">MAD</span>

            </div>

        </div>

        <button type="submit" class="btn btn-spendwise">

            <i class="bi bi-check-circle"></i>

            Enregistrer le budget

        </button>

    </form>

</div>

<div class="content-card">

    <h4 class="mb-4">

        <i class="bi bi-clock-history"></i>

        Historique des budgets

    </h4>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th>Période</th>
                    <th>Budget</th>
                    <th>Dépenses</th>
                    <th>Restant</th>
                    <th>Utilisation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($historique as $element)

                    <tr>

                        <td>
                            {{ str_pad($element->mois, 2, '0', STR_PAD_LEFT) }}/{{ $element->annee }}
                        </td>

                        <td>
                            {{ number_format($element->montant_budget, 2, ',', ' ') }} MAD
                        </td>

                        <td class="text-danger">
                            {{ number_format($element->total_depenses, 2, ',', ' ') }} MAD
                        </td>

                        <td class="{{ $element->restant >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($element->restant, 2, ',', ' ') }} MAD
                        </td>

                        <td>
                            {{ $element->pourcentage }} %
                        </td>

                        <td>

                            @if($element->pourcentage > 100)

                                <span class="badge bg-danger">
                                    Dépassé
                                </span>

                            @elseif($element->pourcentage >= 80)

                                <span class="badge bg-warning text-dark">
                                    Attention
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Respecté
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('budgets.index', [
                                'mois' => $element->mois,
                                'annee' => $element->annee
                            ]) }}"
                               class="btn btn-outline-primary btn-sm"
                               title="Consulter le budget">

                                <i class="bi bi-eye"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center text-muted py-4">
                            Aucun budget enregistré.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
