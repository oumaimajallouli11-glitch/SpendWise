
<?php

session_start();

if (!isset($_SESSION["id_utilisateur"])) {

    header("Location: login.php");
    exit;

}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$pageTitle = "Gestion des transactions";

$erreur = "";

$succes = $_SESSION["message_transaction"] ?? "";

unset($_SESSION["message_transaction"]);

// ===================================
// DELETE : supprimer une transaction
// ===================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf"],
        $_POST["csrf"] ?? ""
    )) {

        http_response_code(403);
        exit("Requête non autorisée.");

    }

    if (($_POST["action"] ?? "") === "supprimer") {

        $id_transaction =
            (int) ($_POST["id_transaction"] ?? 0);

        try {

            $requete = $pdo->prepare(
                "DELETE FROM transactions
                 WHERE id_transaction = ?
                 AND id_utilisateur = ?"
            );

            $requete->execute([
                $id_transaction,
                $id_utilisateur
            ]);

            if ($requete->rowCount() > 0) {

                $_SESSION["message_transaction"] =
                    "Transaction supprimée avec succès.";

                header("Location: transactions.php");
                exit;

            } else {

                $erreur = "Transaction introuvable.";

            }

        } catch (PDOException $e) {

            $erreur =
                "Impossible de supprimer la transaction.";

        }

    }

}

// ===================================
// Récupérer les filtres
// ===================================

$type = $_GET["type"] ?? "";

$domaine = $_GET["domaine"] ?? "";

$date_debut = $_GET["date_debut"] ?? "";

$date_fin = $_GET["date_fin"] ?? "";

// Construire les conditions SQL

$conditions = " WHERE t.id_utilisateur = ? ";

$parametres = [$id_utilisateur];

// Filtre par type

if (in_array($type, ["depense", "revenu"], true)) {

    $conditions .= " AND t.type_transaction = ? ";

    $parametres[] = $type;

}

// Filtre par domaine

if (in_array(
    $domaine,
    ["personnel", "professionnel"],
    true
)) {

    $conditions .= " AND t.domaine = ? ";

    $parametres[] = $domaine;

}

// Filtre par date de début

if ($date_debut !== "") {

    $date = DateTime::createFromFormat(
        "!Y-m-d", $date_debut
    );

    if ($date && $date->format("Y-m-d") === $date_debut) {

        $conditions .= " AND t.date_transaction >= ? ";

        $parametres[] = $date_debut;

    } else {

        $erreur = "Date de début invalide.";

    }

}

// Filtre par date de fin

if ($date_fin !== "") {

    $date = DateTime::createFromFormat(
        "!Y-m-d", $date_fin
    );

    if ($date && $date->format("Y-m-d") === $date_fin) {

        $conditions .= " AND t.date_transaction <= ? ";

        $parametres[] = $date_fin;

    } else {

        $erreur = "Date de fin invalide.";

    }

}

if (
    $date_debut !== "" &&
    $date_fin !== "" &&
    $date_debut > $date_fin
) {

    $erreur = "La date de début doit précéder la date de fin.";

}

// ===================================
// READ : récupérer les transactions
// ===================================

$sql = "SELECT t.*, c.nom_categorie
        FROM transactions t
        INNER JOIN categories c
        ON t.id_categorie = c.id_categorie
        AND t.id_utilisateur = c.id_utilisateur";

$sql .= $conditions;

$sql .= " ORDER BY t.date_transaction DESC,
                   t.id_transaction DESC";

$requete = $pdo->prepare($sql);

$requete->execute($parametres);

$transactions = $requete->fetchAll();

// ===================================
// Calcul des totaux filtrés
// ===================================

$sqlTotaux = "
    SELECT
        COALESCE(SUM(
            CASE WHEN t.type_transaction = 'revenu'
            THEN t.montant ELSE 0 END
        ), 0) AS revenus,

        COALESCE(SUM(
            CASE WHEN t.type_transaction = 'depense'
            THEN t.montant ELSE 0 END
        ), 0) AS depenses

    FROM transactions t
";

$sqlTotaux .= $conditions;

$requete = $pdo->prepare($sqlTotaux);

$requete->execute($parametres);

$totaux = $requete->fetch();

$total_revenus = $totaux["revenus"];

$total_depenses = $totaux["depenses"];

$solde = $total_revenus - $total_depenses;

require __DIR__ . "/includes/header.php";

?>

<!-- Titre et bouton d'ajout -->

<div class="transaction-heading mb-4">

    <div>

        <h3>Mes transactions</h3>

        <p class="text-muted mb-0">

            Gérez vos dépenses et vos revenus.

        </p>

    </div>

    <a href="transaction_form.php"
       class="btn btn-spendwise">

        <i class="bi bi-plus-circle"></i>

        Nouvelle transaction

    </a>

</div>


<!-- Messages -->

<?php if ($erreur !== ""): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars($erreur) ?>

    </div>

<?php endif; ?>

<?php if ($succes !== ""): ?>

    <div class="alert alert-success">

        <?= htmlspecialchars($succes) ?>

    </div>

<?php endif; ?>


<!-- Indicateurs financiers -->

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="stat-card">

            <p>Revenus de la sélection</p>

            <h3 class="stat-income">

                <?= number_format(
                    $total_revenus, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <p>Dépenses de la sélection</p>

            <h3 class="stat-expense">

                <?= number_format(
                    $total_depenses, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <p>Solde de la sélection</p>

            <h3 class="<?= $solde < 0
                ? 'stat-expense' : 'stat-income' ?>">

                <?= number_format(
                    $solde, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

</div>


<!-- Formulaire de filtrage -->

<div class="content-card">

    <h3>

        <i class="bi bi-funnel"></i>

        Filtrer les transactions

    </h3>

    <form method="GET" action="transactions.php">

        <div class="row">

            <div class="col-md-3">

                <label for="type">Type</label>

                <select name="type"
                        id="type"
                        class="form-select">

                    <option value="">Tous les types</option>

                    <option value="depense"
                        <?= $type === "depense"
                            ? "selected" : "" ?>>

                        Dépense

                    </option>

                    <option value="revenu"
                        <?= $type === "revenu"
                            ? "selected" : "" ?>>

                        Revenu

                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <label for="domaine">Domaine</label>

                <select name="domaine"
                        id="domaine"
                        class="form-select">

                    <option value="">Tous les domaines</option>

                    <option value="personnel"
                        <?= $domaine === "personnel"
                            ? "selected" : "" ?>>

                        Personnel

                    </option>

                    <option value="professionnel"
                        <?= $domaine === "professionnel"
                            ? "selected" : "" ?>>

                        Professionnel

                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <label for="date_debut">Date de début</label>

                <input type="date"
                       name="date_debut"
                       id="date_debut"
                       class="form-control"
                       value="<?= htmlspecialchars($date_debut) ?>">

            </div>

            <div class="col-md-3">

                <label for="date_fin">Date de fin</label>

                <input type="date"
                       name="date_fin"
                       id="date_fin"
                       class="form-control"
                       value="<?= htmlspecialchars($date_fin) ?>">

            </div>

        </div>

        <button type="submit"
                class="btn btn-spendwise">

            Filtrer

        </button>

        <a href="transactions.php"
           class="btn btn-secondary">

            Réinitialiser

        </a>

    </form>

</div>


<!-- Tableau des transactions -->

<div class="content-card">

    <h3>

        Historique des transactions

        <span class="text-muted">

            (<?= count($transactions) ?>)

        </span>

    </h3>

    <div class="table-responsive">

        <table class="table table-hover">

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

            <?php if (empty($transactions)): ?>

                <tr>

                    <td colspan="7"
                        class="text-center text-muted">

                        Aucune transaction trouvée.

                    </td>

                </tr>

            <?php endif; ?>

            <?php foreach ($transactions as $transaction): ?>

                <tr>

                    <!-- Date -->

                    <td>

                        <?= date(
                            "d/m/Y",
                            strtotime(
                                $transaction["date_transaction"]
                            )
                        ) ?>

                    </td>

                    <!-- Catégorie -->

                    <td>

                        <?= htmlspecialchars(
                            $transaction["nom_categorie"]
                        ) ?>

                    </td>

                    <!-- Type -->

                    <td>

                        <?php if (
                            $transaction["type_transaction"]
                            === "depense"
                        ): ?>

                            <span class="type-depense">
                                Dépense
                            </span>

                        <?php else: ?>

                            <span class="type-revenu">
                                Revenu
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- Domaine -->

                    <td>

                        <span class="domain-label">

                            <?= htmlspecialchars(
                                ucfirst($transaction["domaine"])
                            ) ?>

                        </span>

                    </td>

                    <!-- Description -->

                    <td class="transaction-description">

                        <?= htmlspecialchars(
                            $transaction["description"] ?: "-"
                        ) ?>

                    </td>

                    <!-- Montant -->

                    <td class="<?= $transaction["type_transaction"]
                        === "revenu"
                        ? "amount-income"
                        : "amount-expense" ?>">

                        <?= $transaction["type_transaction"]
                            === "revenu"
                            ? "+" : "-" ?>

                        <?= number_format(
                            $transaction["montant"],
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <!-- Actions -->

                    <td>

                        <a href="transaction_form.php?id=<?= (int)
                            $transaction["id_transaction"] ?>"

                           class="btn btn-outline-primary btn-sm"
                           title="Modifier"
                           aria-label="Modifier">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form method="POST"
                              action="transactions.php"
                              class="d-inline"
                              onsubmit="return confirm(
                              'Voulez-vous supprimer cette transaction ?'
                              );">

                            <input type="hidden"
                                   name="csrf"
                                   value="<?= htmlspecialchars(
                                       $_SESSION["csrf"]
                                   ) ?>">

                            <input type="hidden"
                                   name="action"
                                   value="supprimer">

                            <input type="hidden"
                                   name="id_transaction"
                                   value="<?= (int)
                                       $transaction["id_transaction"] ?>">

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                    title="Supprimer"
                                    aria-label="Supprimer">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php

require __DIR__ . "/includes/footer.php";

?>
