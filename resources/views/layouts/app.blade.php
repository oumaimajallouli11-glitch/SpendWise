
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SpendWise') - SpendWise</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

<div class="app-layout">

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-wallet2"></i>
            <span>SpendWise</span>
        </div>

        <div class="sidebar-subtitle">
            Gestion intelligente des dépenses
        </div>

        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                Tableau de bord
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                Catégories
            </a>

            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                Transactions
            </a>

            <a href="{{ route('budgets.index') }}"
               class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                <i class="bi bi-piggy-bank"></i>
                Budgets
            </a>

            <a href="{{ route('statistiques.index') }}"
               class="nav-link {{ request()->routeIs('statistiques.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                Statistiques
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    Déconnexion
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="top-header">

            <div class="d-flex align-items-center gap-3">

                <button type="button"
                        class="btn btn-light d-md-none"
                        id="sidebarToggle"
                        aria-label="Afficher le menu">
                    <i class="bi bi-list"></i>
                </button>

                <h1 class="page-title">
                    @yield('title', 'Tableau de bord')
                </h1>

            </div>

            <div class="user-profile">

                <div class="user-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <strong>
                        {{ auth()->user()->prenom }}
                        {{ auth()->user()->nom }}
                    </strong>

                    <small class="d-block">
                        Mon compte
                    </small>
                </div>

            </div>

        </header>

        <div class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">

                    <strong>Veuillez corriger les erreurs suivantes :</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @yield('content')

        </div>

        <footer class="app-footer">
            &copy; {{ date('Y') }} SpendWise.
            Tous droits réservés.
        </footer>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

@stack('scripts')

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
