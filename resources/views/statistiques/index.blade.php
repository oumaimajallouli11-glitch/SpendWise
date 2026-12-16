
@extends('layouts.app')

@section('title', 'Statistiques')

@section('content')

<div class="mb-4">
    <h2>Analyse financière</h2>
    <p class="text-muted">
        Visualisez vos revenus, vos dépenses et leur évolution.
    </p>
</div>

<div class="content-card mb-4">

    <form action="{{ route('statistiques.index') }}" method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-md-9">

                <label for="annee" class="form-label">
                    Année d'analyse
                </label>

                <input type="number"
                       name="annee"
                       id="annee"
                       class="form-control"
                       min="2000"
                       max="2100"
                       value="{{ $annee }}"
                       required>

            </div>

            <div class="col-md-3">

                <button type="submit" class="btn btn-spendwise w-100">
                    <i class="bi bi-funnel"></i>
                    Afficher
                </button>

            </div>

        </div>

    </form>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card stat-income">

            <i class="bi bi-arrow-down-circle fs-3"></i>
            <p>Revenus annuels</p>

            <h3>
                {{ number_format($totalRevenus, 2, ',', ' ') }} MAD
            </h3>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-expense">

            <i class="bi bi-arrow-up-circle fs-3"></i>
            <p>Dépenses annuelles</p>

            <h3>
                {{ number_format($totalDepenses, 2, ',', ' ') }} MAD
            </h3>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">

            <i class="bi bi-wallet2 fs-3"></i>
            <p>Solde annuel</p>

            <h3 class="{{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($solde, 2, ',', ' ') }} MAD
            </h3>

        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="content-card chart-card h-100">

            <h4 class="mb-4">
                <i class="bi bi-pie-chart"></i>
                Dépenses par catégorie
            </h4>

            @if(count($categories) > 0)

                <div class="chart-container">
                    <canvas id="categoriesChart"></canvas>
                </div>

            @else

                <div class="chart-empty text-center text-muted py-5">
                    Aucune dépense enregistrée.
                </div>

            @endif

        </div>

    </div>

    <div class="col-lg-6">

        <div class="content-card chart-card h-100">

            <h4 class="mb-4">
                <i class="bi bi-bar-chart"></i>
                Revenus et dépenses
            </h4>

            <div class="chart-container">
                <canvas id="comparaisonChart"></canvas>
            </div>

        </div>

    </div>

    <div class="col-12">

        <div class="content-card chart-card">

            <h4 class="mb-4">
                <i class="bi bi-graph-up"></i>
                Évolution mensuelle
            </h4>

            <div class="chart-container chart-large">
                <canvas id="evolutionChart"></canvas>
            </div>

        </div>

    </div>

    <div class="col-12">

        <div class="content-card chart-card">

            <h4 class="mb-4">
                <i class="bi bi-briefcase"></i>
                Comparaison par domaine
            </h4>

            <div class="chart-container">
                <canvas id="domainesChart"></canvas>
            </div>

        </div>

    </div>

</div>

<div class="content-card">

    <h4 class="mb-4">
        Détails financiers par domaine
    </h4>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Domaine</th>
                    <th>Revenus</th>
                    <th>Dépenses</th>
                    <th>Solde</th>
                </tr>
            </thead>

            <tbody>

                @foreach($domaines as $index => $domaine)

                    <tr>

                        <td>
                            {{ ucfirst($domaine) }}
                        </td>

                        <td class="text-success fw-bold">
                            {{ number_format($revenusDomaines[$index], 2, ',', ' ') }} MAD
                        </td>

                        <td class="text-danger fw-bold">
                            {{ number_format($depensesDomaines[$index], 2, ',', ' ') }} MAD
                        </td>

                        <td class="{{ $revenusDomaines[$index] - $depensesDomaines[$index] >= 0 ? 'text-success' : 'text-danger' }}">

                            {{ number_format($revenusDomaines[$index] - $depensesDomaines[$index], 2, ',', ' ') }} MAD

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection


@push('scripts')

@php
    $chartData = [
        'categories' => $categories,
        'montantsCategories' => $montantsCategories,
        'totalRevenus' => (float) $totalRevenus,
        'totalDepenses' => (float) $totalDepenses,
        'revenusMensuels' => $revenusMensuels,
        'depensesMensuelles' => $depensesMensuelles,
        'revenusDomaines' => $revenusDomaines,
        'depensesDomaines' => $depensesDomaines
    ];
@endphp

<div id="spendwise-chart-data"
     data-charts="{{ json_encode($chartData) }}"
     hidden>
</div>

<script>
    window.spendwiseCharts = JSON.parse(
        document.getElementById('spendwise-chart-data').dataset.charts
    );
</script>

@endpush


