
<?php

session_start();

// Vérification de la connexion

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$erreur = "";

// Identifiant de la transaction à modifier

$id_transaction = (int) ($_GET["id"] ?? 0);

$mode_modification = $id_transaction > 0;

$pageTitle = $mode_modification
    ? "Modifier une transaction"
    : "Nouvelle transaction";

// Valeurs initiales du formulaire

$transaction = [
    "montant" => "",
    "date_transaction" => date("Y-m-d"),
    "type_transaction" => "depense",
    "domaine" => "personnel",
    "id_categorie" => "",
    "description" => ""
];

// ===================================
// Récupérer les données à modifier
// ===================================

if ($mode_modification) {

    $requete = $pdo->prepare(
        "SELECT * FROM transactions
         WHERE id_transaction = ?
         AND id_utilisateur = ?"
    );

    $requete->execute([
        $id_transaction,
        $id_utilisateur
    ]);

    $transaction = $requete->fetch();

    if (!$transaction) {

        http_response_code(404);
        exit("Transaction introuvable.");

    }

}

// ===================================
// Récupérer les catégories
// ===================================

$requete = $pdo->prepare(
    "SELECT * FROM categories
     WHERE id_utilisateur = ?
     ORDER BY nom_categorie ASC"
);

$requete->execute([$id_utilisateur]);

$categories = $requete->fetchAll();

// ===================================
// Traitement du formulaire
// ===================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Vérifier le jeton CSRF

    if (!hash_equals(
        $_SESSION["csrf"],
        $_POST["csrf"] ?? ""
    )) {

        http_response_code(403);
        exit("Requête non autorisée.");

    }

    // Récupération des données

    $montant = trim($_POST["montant"] ?? "");

    $date_transaction =
        $_POST["date_transaction"] ?? "";

    $type_transaction =
        $_POST["type_transaction"] ?? "";

    $domaine = $_POST["domaine"] ?? "";

    $id_categorie =
        (int) ($_POST["id_categorie"] ?? 0);

    $description =
        trim($_POST["description"] ?? "");

    // Conserver les valeurs en cas d'erreur

    $transaction = [
        "montant" => $montant,
        "date_transaction" => $date_transaction,
        "type_transaction" => $type_transaction,
        "domaine" => $domaine,
        "id_categorie" => $id_categorie,
        "description" => $description
    ];

    // Vérification de la date

    $date = DateTime::createFromFormat(
        "!Y-m-d",
        $date_transaction
    );

    // Validation des données

    if (
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $montant)
        || (float) $montant <= 0
    ) {

        $erreur = "Veuillez saisir un montant positif valide.";

    } elseif (
        !$date ||
        $date->format("Y-m-d") !== $date_transaction ||
        $date_transaction < "1000-01-01"
    ) {

        $erreur = "Date invalide.";

    } elseif (!in_array(
        $type_transaction,
        ["depense", "revenu"],
        true
    )) {

        $erreur = "Type de transaction invalide.";

    } elseif (!in_array(
        $domaine,
        ["personnel", "professionnel"],
        true
    )) {

        $erreur = "Domaine invalide.";

    } elseif (mb_strlen($description) > 255) {

        $erreur = "La description est trop longue.";

    } else {

        // Vérifier la catégorie et son propriétaire

        $requete = $pdo->prepare(
            "SELECT id_categorie
             FROM categories
             WHERE id_categorie = ?
             AND id_utilisateur = ?
             AND type_categorie = ?"
        );

        $requete->execute([
            $id_categorie,
            $id_utilisateur,
            $type_transaction
        ]);

        if (!$requete->fetch()) {

            $erreur =
                "Veuillez sélectionner une catégorie compatible.";

        } else {

            try {

                // ===================================
                // UPDATE : modifier une transaction
                // ===================================

                if ($mode_modification) {

                    $requete = $pdo->prepare(
                        "UPDATE transactions
                         SET montant = ?,
                             date_transaction = ?,
                             type_transaction = ?,
                             domaine = ?,
                             id_categorie = ?,
                             description = ?
                         WHERE id_transaction = ?
                         AND id_utilisateur = ?"
                    );

                    $requete->execute([
                        $montant,
                        $date_transaction,
                        $type_transaction,
                        $domaine,
                        $id_categorie,
                        $description,
                        $id_transaction,
                        $id_utilisateur
                    ]);

                    $_SESSION["message_transaction"] =
                        "Transaction modifiée avec succès.";

                } else {

                    // ===================================
                    // CREATE : ajouter une transaction
                    // ===================================

                    $requete = $pdo->prepare(
                        "INSERT INTO transactions
                         (
                             montant,
                             date_transaction,
                             type_transaction,
                             domaine,
                             description,
                             id_utilisateur,
                             id_categorie
                         )
                         VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );

                    $requete->execute([
                        $montant,
                        $date_transaction,
                        $type_transaction,
                        $domaine,
                        $description,
                        $id_utilisateur,
                        $id_categorie
                    ]);

                    $_SESSION["message_transaction"] =
                        "Transaction ajoutée avec succès.";

                }

                header("Location: transactions.php");
                exit;

            } catch (PDOException $e) {

                $erreur =
                    "Impossible d'enregistrer la transaction.";

            }

        }

    }

}

require __DIR__ . "/includes/header.php";

?>

<!-- Message d'erreur -->

<?php if ($erreur !== ""): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars($erreur) ?>

    </div>

<?php endif; ?>


<!-- Vérifier la présence de catégories -->

<?php if (empty($categories)): ?>

    <div class="alert alert-warning">

        Vous devez créer une catégorie avant
        d'ajouter une transaction.

        <a href="categories.php">
            Créer une catégorie
        </a>

    </div>

<?php else: ?>


<div class="content-card transaction-form-card">

    <h3>

        <?= $mode_modification
            ? "Modifier la transaction"
            : "Ajouter une transaction" ?>

    </h3>

    <form method="POST" id="transactionForm">

        <input type="hidden"
               name="csrf"
               value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

        <div class="row">

            <!-- Type de transaction -->

            <div class="col-md-6">

                <label for="type_transaction">
                    Type de transaction
                </label>

                <select name="type_transaction"
                        id="type_transaction"
                        class="form-select"
                        required>

                    <option value="depense"
                        <?= $transaction["type_transaction"]
                            === "depense"
                            ? "selected" : "" ?>>

                        Dépense

                    </option>

                    <option value="revenu"
                        <?= $transaction["type_transaction"]
                            === "revenu"
                            ? "selected" : "" ?>>

                        Revenu

                    </option>

                </select>

            </div>


            <!-- Montant -->

            <div class="col-md-6">

                <label for="montant">
                    Montant (DH)
                </label>

                <input type="number"
                       name="montant"
                       id="montant"
                       class="form-control"
                       min="0.01"
                       max="9999999999.99"
                       step="0.01"
                       placeholder="0.00"
                       value="<?= htmlspecialchars(
                           $transaction["montant"]
                       ) ?>"
                       required>

            </div>


            <!-- Date -->

            <div class="col-md-6">

                <label for="date_transaction">
                    Date
                </label>

                <input type="date"
                       name="date_transaction"
                       id="date_transaction"
                       class="form-control"
                       value="<?= htmlspecialchars(
                           $transaction["date_transaction"]
                       ) ?>"
                       required>

            </div>


            <!-- Domaine -->

            <div class="col-md-6">

                <label for="domaine">
                    Domaine
                </label>

                <select name="domaine"
                        id="domaine"
                        class="form-select"
                        required>

                    <option value="personnel"
                        <?= $transaction["domaine"]
                            === "personnel"
                            ? "selected" : "" ?>>

                        Personnel

                    </option>

                    <option value="professionnel"
                        <?= $transaction["domaine"]
                            === "professionnel"
                            ? "selected" : "" ?>>

                        Professionnel

                    </option>

                </select>

            </div>


            <!-- Catégorie -->

            <div class="col-md-12">

                <label for="id_categorie">
                    Catégorie
                </label>

                <select name="id_categorie"
                        id="id_categorie"
                        class="form-select"
                        required>

                    <option value="">
                        Sélectionner une catégorie
                    </option>

                    <?php foreach ($categories as $categorie): ?>

                        <option
                            value="<?= (int)
                                $categorie["id_categorie"] ?>"

                            data-type="<?= htmlspecialchars(
                                $categorie["type_categorie"]
                            ) ?>"

                            <?= (int) $transaction["id_categorie"]
                                === (int) $categorie["id_categorie"]
                                ? "selected" : "" ?>>

                            <?= htmlspecialchars(
                                $categorie["nom_categorie"]
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <small>
                    <a href="categories.php">
                        Gérer mes catégories
                    </a>
                </small>

            </div>


            <!-- Description -->

            <div class="col-md-12 mt-3">

                <label for="description">
                    Description (facultative)
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control"
                          rows="4"
                          maxlength="255"
                          placeholder="Ajouter une description..."><?= htmlspecialchars(
                              $transaction["description"] ?? ""
                          ) ?></textarea>

            </div>

        </div>

        <div class="mt-4">

            <button type="submit"
                    class="btn btn-spendwise">

                <i class="bi bi-check-circle"></i>

                <?= $mode_modification
                    ? "Enregistrer les modifications"
                    : "Ajouter la transaction" ?>

            </button>

            <a href="transactions.php"
               class="btn btn-secondary">

                Annuler

            </a>

        </div>

    </form>

</div>

<?php endif; ?>

<?php

require __DIR__ . "/includes/footer.php";

?>
