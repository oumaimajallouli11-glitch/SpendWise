
@extends('layouts.auth')

@section('title', 'Inscription')

@section('content')

    <div class="auth-heading">
        <h2>Créer un compte</h2>
        <p>Commencez à gérer vos finances avec SpendWise.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="nom" class="form-label">Nom</label>

                <input type="text"
                       id="nom"
                       name="nom"
                       class="form-control"
                       placeholder="Votre nom"
                       value="{{ old('nom') }}"
                       maxlength="50"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="prenom" class="form-label">Prénom</label>

                <input type="text"
                       id="prenom"
                       name="prenom"
                       class="form-control"
                       placeholder="Votre prénom"
                       value="{{ old('prenom') }}"
                       maxlength="50"
                       required>
            </div>

        </div>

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
                       maxlength="150"
                       required>

            </div>

        </div>

        <div class="mb-3">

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
                       placeholder="Minimum 8 caractères"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="btn btn-outline-secondary"
                        id="showPassword"
                        aria-label="Afficher le mot de passe">
                    <i class="bi bi-eye"></i>
                </button>

            </div>

        </div>

        <div class="mb-4">

            <label for="password_confirmation" class="form-label">
                Confirmer le mot de passe
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-shield-lock"></i>
                </span>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Confirmez votre mot de passe"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

            </div>

        </div>

        <button type="submit" class="btn btn-spendwise w-100">
            <i class="bi bi-person-plus"></i>
            Créer mon compte
        </button>

    </form>

    <div class="auth-link text-center mt-4">

        <p>
            Vous avez déjà un compte ?

            <a href="{{ route('login') }}">
                Se connecter
            </a>
        </p>

    </div>

@endsection
