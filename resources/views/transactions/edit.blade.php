
@extends('layouts.app')

@section('title', 'Modifier une transaction')

@section('content')

<div class="mb-4">
    <h2>Modifier une transaction</h2>
    <p class="text-muted">
        Modifiez les informations de votre transaction.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('transactions.update', $transaction->id_transaction) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-md-6">

                <label for="type_transaction" class="form-label">
                    Type de transaction
                </label>

                <select name="type_transaction"
                        id="type_transaction"
                        class="form-select"
                        required>

                    <option value="depense"
                        @selected(old('type_transaction', $transaction->type_transaction) === 'depense')>
                        Dépense
                    </option>

                    <option value="revenu"
                        @selected(old('type_transaction', $transaction->type_transaction) === 'revenu')>
                        Revenu
                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label for="montant" class="form-label">
                    Montant
                </label>

                <div class="input-group">

                    <input type="number"
                           name="montant"
                           id="montant"
                           class="form-control"
                           min="0.01"
                           max="9999999999.99"
                           step="0.01"
                           value="{{ old('montant', $transaction->montant) }}"
                           required>

                    <span class="input-group-text">MAD</span>

                </div>

            </div>

            <div class="col-md-6">

                <label for="id_categorie" class="form-label">
                    Catégorie
                </label>

                <select name="id_categorie"
                        id="id_categorie"
                        class="form-select"
                        required>

                    <option value="">Choisir une catégorie</option>

                    @foreach($categories as $categorie)

                        <option value="{{ $categorie->id_categorie }}"
                                data-type="{{ $categorie->type_categorie }}"
                                @selected(old('id_categorie', $transaction->id_categorie) == $categorie->id_categorie)>

                            {{ $categorie->nom_categorie }}
                            ({{ $categorie->type_categorie === 'depense' ? 'Dépense' : 'Revenu' }})

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6">

                <label for="domaine" class="form-label">
                    Domaine
                </label>

                <select name="domaine"
                        id="domaine"
                        class="form-select"
                        required>

                    <option value="personnel"
                        @selected(old('domaine', $transaction->domaine) === 'personnel')>
                        Personnel
                    </option>

                    <option value="professionnel"
                        @selected(old('domaine', $transaction->domaine) === 'professionnel')>
                        Professionnel
                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label for="date_transaction" class="form-label">
                    Date de transaction
                </label>

                <input type="date"
                       name="date_transaction"
                       id="date_transaction"
                       class="form-control"
                       value="{{ old('date_transaction', $transaction->date_transaction->format('Y-m-d')) }}"
                       required>

            </div>

            <div class="col-12">

                <label for="description" class="form-label">
                    Description (facultative)
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control"
                          rows="4"
                          maxlength="255">{{ old('description', $transaction->description) }}</textarea>

            </div>

        </div>

        <div class="d-flex gap-2 flex-wrap mt-4">

            <button type="submit" class="btn btn-spendwise">
                <i class="bi bi-check-circle"></i>
                Enregistrer les modifications
            </button>

            <a href="{{ route('transactions.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Annuler
            </a>

        </div>

    </form>

</div>

@endsection
