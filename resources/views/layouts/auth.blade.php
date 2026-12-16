
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Authentification') - SpendWise</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="auth-body">

    <div class="auth-container">

        <div class="auth-brand">

            <div class="auth-logo">
                <i class="bi bi-wallet2"></i>
            </div>

            <h1>SpendWise</h1>

            <p>Gérez vos finances en toute simplicité.</p>

            <div class="auth-features">

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Suivez vos dépenses et revenus
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Gérez vos budgets mensuels
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Analysez vos statistiques
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Séparez vos finances personnelles et professionnelles
                </div>

            </div>

        </div>

        <div class="auth-form">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/script.js') }}"></script>

    @stack('scripts')

</body>
</html>
