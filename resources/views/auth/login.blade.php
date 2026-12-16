
@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')

    <div class="auth-heading">
        <h2>Bienvenue !</h2>
        <p>Connectez-vous pour accéder à votre espace.</p>
    </div>

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label for="email" class="form-label">
                Adresse e-mail
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       placeholder="exemple@email.com"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       required
                       autofocus>

            </div>

        </div>

        <div class="mb-4">

            <label for="password" class="form-label">
                Mot de passe
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Votre mot de passe"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="btn btn-outline-secondary"
                        id="showPassword"
                        aria-label="Afficher le mot de passe">

                    <i class="bi bi-eye"></i>

                </button>

            </div>

        </div>

        <button type="submit" class="btn btn-spendwise w-100">
            <i class="bi bi-box-arrow-in-right"></i>
            Se connecter
        </button>

    </form>

    <div class="auth-link text-center mt-4">

        <p>
            Vous n'avez pas encore de compte ?

            <a href="{{ route('register') }}">
                Créer un compte
            </a>
        </p>

    </div>

@endsection
