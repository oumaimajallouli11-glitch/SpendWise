
<?php

session_start();

if (!isset($_SESSION["id_utilisateur"])) {

    header("Location: login.php");
    exit;

}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$pageTitle = "Tableau de bord";

$mois = (int) date("n");

$annee = (int) date("Y");

$mois_noms = [
    1 => "Janvier",
    2 => "Février",
    3 => "Mars",
    4 => "Avril",
    5 => "Mai",
    6 => "Juin",
    7 => "Juillet",
    8 => "Août",
    9 => "Septembre",
    10 => "Octobre",
    11 => "Novembre",
    12 => "Décembre"
];

// =====================================
// Indicateurs financiers généraux
// =====================================

$requete = $pdo->prepare(
    "SELECT

        COALESCE(SUM(
            CASE WHEN type_transaction = 'revenu'
            THEN montant ELSE 0 END
        ), 0) AS revenus,

        COALESCE(SUM(
            CASE WHEN type_transaction = 'depense'
            THEN montant ELSE 0 END
        ), 0) AS depenses

     FROM transactions
     WHERE id_utilisateur = ?"
);

$requete->execute([$id_utilisateur]);

$totaux = $requete->fetch();

$total_revenus = $totaux["revenus"];

$total_depenses = $totaux["depenses"];

$solde = $total_revenus - $total_depenses;

// Nombre de catégories

$requete = $pdo->prepare(
    "SELECT COUNT(*)
     FROM categories
     WHERE id_utilisateur = ?"
);

$requete->execute([$id_utilisateur]);

$total_categories = $requete->fetchColumn();

// =====================================
// Budget du mois actuel
// =====================================

$requete = $pdo->prepare(
    "SELECT montant_budget
     FROM budgets
     WHERE id_utilisateur = ?
     AND mois = ?
     AND annee = ?"
);

$requete->execute([
    $id_utilisateur,
    $mois,
    $annee
]);

$budget = $requete->fetch();

// Dépenses du mois actuel

$requete = $pdo->prepare(
    "SELECT COALESCE(SUM(montant), 0)
     FROM transactions
     WHERE id_utilisateur = ?
     AND type_transaction = 'depense'
     AND MONTH(date_transaction) = ?
     AND YEAR(date_transaction) = ?"
);

$requete->execute([
    $id_utilisateur,
    $mois,
    $annee
]);

$depenses_mois = (float) $requete->fetchColumn();

$montant_budget = $budget
    ? (float) $budget["montant_budget"]
    : 0;

$budget_restant =
    $montant_budget - $depenses_mois;

$pourcentage = $montant_budget > 0
    ? ($depenses_mois / $montant_budget) * 100
    : 0;

$couleur = $pourcentage > 100
    ? "danger"
    : ($pourcentage >= 80 ? "warning" : "success");

// =====================================
// Transactions récentes
// =====================================

$requete = $pdo->prepare(
    "SELECT t.*, c.nom_categorie

     FROM transactions t

     INNER JOIN categories c
     ON t.id_categorie = c.id_categorie
     AND t.id_utilisateur = c.id_utilisateur

     WHERE t.id_utilisateur = ?

     ORDER BY
        t.date_transaction DESC,
        t.id_transaction DESC

     LIMIT 5"
);

$requete->execute([$id_utilisateur]);

$transactions_recentes = $requete->fetchAll();

require __DIR__ . "/includes/header.php";

?>

<!-- Message de bienvenue -->

<div class="transaction-heading mb-4">

    <div>

        <h3>

            Bienvenue,
            <?= htmlspecialchars($_SESSION["prenom"]) ?> !

        </h3>

        <p class="text-muted">

            Voici un aperçu de votre situation financière.

        </p>

    </div>

    <a href="transaction_form.php"
       class="btn btn-spendwise">

        <i class="bi bi-plus-circle"></i>

        Nouvelle transaction

    </a>

</div>


<!-- Indicateurs généraux -->

<h5 class="mb-3">

    Situation financière globale

</h5>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Solde total</p>

            <h3 class="<?= $solde < 0
                ? "stat-expense" : "stat-income" ?>">

                <?= number_format(
                    $solde, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Total des revenus</p>

            <h3 class="stat-income">

                <?= number_format(
                    $total_revenus, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Total des dépenses</p>

            <h3 class="stat-expense">

                <?= number_format(
                    $total_depenses, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Nombre de catégories</p>

            <h3><?= (int) $total_categories ?></h3>

        </div>

    </div>

</div>


<!-- Budget mensuel -->

<div class="budget-summary">

    <h3>

        <i class="bi bi-wallet"></i>

        Suivi du budget mensuel

    </h3>

    <p class="budget-period">

        <?= $mois_noms[$mois] . " " . $annee ?>

    </p>

    <?php if ($budget): ?>

        <div class="budget-detail">

            <span>Budget défini</span>

            <strong>

                <?= number_format(
                    $montant_budget, 2, ",", " "
                ) ?> DH

            </strong>

        </div>

        <div class="budget-detail">

            <span>Dépenses du mois</span>

            <strong class="amount-expense">

                <?= number_format(
                    $depenses_mois, 2, ",", " "
                ) ?> DH

            </strong>

        </div>

        <div class="budget-detail">

            <span>Budget restant</span>

            <strong class="<?= $budget_restant < 0
                ? "amount-expense"
                : "amount-income" ?>">

                <?= number_format(
                    $budget_restant, 2, ",", " "
                ) ?> DH

            </strong>

        </div>

        <div class="budget-progress-info mt-4">

            <span>Budget consommé</span>

            <strong>

                <?= number_format(
                    $pourcentage, 1, ",", " "
                ) ?> %

            </strong>

        </div>

        <div class="progress">

            <div class="progress-bar bg-<?= $couleur ?>"
                 role="progressbar"
                 aria-valuenow="<?= min($pourcentage, 100) ?>"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 style="width: <?= min($pourcentage, 100) ?>%;">

            </div>

        </div>

        <?php if ($pourcentage > 100): ?>

            <div class="alert alert-danger mt-3">

                <i class="bi bi-exclamation-triangle"></i>

                Attention ! Votre budget est dépassé de

                <?= number_format(
                    abs($budget_restant), 2, ",", " "
                ) ?> DH.

            </div>

        <?php elseif ($budget_restant == 0): ?>

            <div class="alert alert-warning mt-3">

                Votre budget est entièrement consommé.

            </div>

        <?php elseif ($pourcentage >= 80): ?>

            <div class="alert alert-warning mt-3">

                Vous approchez de votre limite budgétaire.

            </div>

        <?php else: ?>

            <div class="alert alert-success mt-3">

                Votre budget est respecté.

            </div>

        <?php endif; ?>

        <a href="budgets.php"
           class="btn btn-outline-success">

            Consulter mon budget

        </a>

    <?php else: ?>

        <div class="alert alert-info">

            Vous n'avez pas encore défini de budget
            pour ce mois.

        </div>

        <p>

            Dépenses du mois :

            <strong>

                <?= number_format(
                    $depenses_mois, 2, ",", " "
                ) ?> DH

            </strong>

        </p>

        <a href="budgets.php"
           class="btn btn-spendwise">

            Définir mon budget

        </a>

    <?php endif; ?>

</div>


<!-- Transactions récentes -->

<div class="content-card">

    <h3>Transactions récentes</h3>

    <div class="table-responsive">

        <table class="table table-hover">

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

            <?php if (empty($transactions_recentes)): ?>

                <tr>

                    <td colspan="5"
                        class="text-center text-muted">

                        Aucune transaction enregistrée.

                    </td>

                </tr>

            <?php endif; ?>

            <?php foreach ($transactions_recentes as $t): ?>

                <tr>

                    <td>

                        <?= date(
                            "d/m/Y",
                            strtotime($t["date_transaction"])
                        ) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars(
                            $t["nom_categorie"]
                        ) ?>

                    </td>

                    <td>

                        <?php if (
                            $t["type_transaction"] === "revenu"
                        ): ?>

                            <span class="type-revenu">

                                Revenu

                            </span>

                        <?php else: ?>

                            <span class="type-depense">

                                Dépense

                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?= htmlspecialchars(
                            ucfirst($t["domaine"])
                        ) ?>

                    </td>

                    <td class="<?= $t["type_transaction"]
                        === "revenu"
                        ? "amount-income"
                        : "amount-expense" ?>">

                        <?= $t["type_transaction"] === "revenu"
                            ? "+" : "-" ?>

                        <?= number_format(
                            $t["montant"], 2, ",", " "
                        ) ?> DH

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <a href="transactions.php"
       class="btn btn-outline-success">

        Voir toutes les transactions

    </a>

</div>

<?php

require __DIR__ . "/includes/footer.php";

?>
