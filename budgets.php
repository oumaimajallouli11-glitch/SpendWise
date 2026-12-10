
<?php

session_start();

// Vérification de l'authentification

if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$pageTitle = "Gestion des budgets";

$erreur = "";

$succes = $_SESSION["message_budget"] ?? "";

unset($_SESSION["message_budget"]);

// Liste des mois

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

// Période sélectionnée

$mois = (int) ($_GET["mois"] ?? date("n"));

$annee = (int) ($_GET["annee"] ?? date("Y"));

if ($mois < 1 || $mois > 12) {
    $mois = (int) date("n");
}

if ($annee < 2000 || $annee > 2100) {
    $annee = (int) date("Y");
}

// =====================================
// CREATE / UPDATE : enregistrer le budget
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf"],
        $_POST["csrf"] ?? ""
    )) {

        http_response_code(403);
        exit("Requête non autorisée.");

    }

    $mois_saisi = (int) ($_POST["mois"] ?? 0);

    $annee_saisie = (int) ($_POST["annee"] ?? 0);

    $montant = trim($_POST["montant_budget"] ?? "");

    // Vérifier les données

    if ($mois_saisi < 1 || $mois_saisi > 12) {

        $erreur = "Mois invalide.";

    } elseif (
        $annee_saisie < 2000 ||
        $annee_saisie > 2100
    ) {

        $erreur = "Année invalide.";

    } elseif (
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $montant)
        || (float) $montant <= 0
    ) {

        $erreur = "Veuillez saisir un montant positif valide.";

    } else {

        $mois = $mois_saisi;
        $annee = $annee_saisie;

        try {

            // Créer ou modifier le budget mensuel

            $requete = $pdo->prepare(
                "INSERT INTO budgets
                 (
                    montant_budget,
                    mois,
                    annee,
                    id_utilisateur
                 )
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    montant_budget = VALUES(montant_budget)"
            );

            $requete->execute([
                $montant,
                $mois,
                $annee,
                $id_utilisateur
            ]);

            $_SESSION["message_budget"] =
                "Budget enregistré avec succès.";

            header(
                "Location: budgets.php?mois=" .
                $mois . "&annee=" . $annee
            );

            exit;

        } catch (PDOException $e) {

            $erreur = "Impossible d'enregistrer le budget.";

        }

    }

}

// =====================================
// READ : récupérer le budget sélectionné
// =====================================

$requete = $pdo->prepare(
    "SELECT *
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

// =====================================
// Calculer les dépenses du mois
// =====================================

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

$total_depenses = (float) $requete->fetchColumn();

// Calcul des indicateurs

$montant_budget = $budget
    ? (float) $budget["montant_budget"]
    : 0;

$budget_restant = $montant_budget - $total_depenses;

$pourcentage = $montant_budget > 0
    ? ($total_depenses / $montant_budget) * 100
    : 0;

// Choisir la couleur de progression

if ($pourcentage > 100) {

    $couleur = "danger";

} elseif ($pourcentage >= 80) {

    $couleur = "warning";

} else {

    $couleur = "success";

}

// =====================================
// Historique des budgets
// =====================================

$requete = $pdo->prepare(
    "SELECT
        b.id_budget,
        b.montant_budget,
        b.mois,
        b.annee,
        COALESCE(SUM(t.montant), 0) AS depenses

     FROM budgets b

     LEFT JOIN transactions t
     ON t.id_utilisateur = b.id_utilisateur
     AND t.type_transaction = 'depense'
     AND MONTH(t.date_transaction) = b.mois
     AND YEAR(t.date_transaction) = b.annee

     WHERE b.id_utilisateur = ?

     GROUP BY
        b.id_budget,
        b.montant_budget,
        b.mois,
        b.annee

     ORDER BY b.annee DESC, b.mois DESC"
);

$requete->execute([$id_utilisateur]);

$historique = $requete->fetchAll();

require __DIR__ . "/includes/header.php";

?>

<!-- Introduction -->

<div class="mb-4">

    <h3>Mes budgets mensuels</h3>

    <p class="text-muted">

        Définissez vos objectifs et contrôlez
        vos dépenses mensuelles.

    </p>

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


<!-- Sélection de la période -->

<div class="content-card">

    <h3>Choisir une période</h3>

    <form method="GET" action="budgets.php">

        <div class="row">

            <div class="col-md-6">

                <label for="filtre_mois">Mois</label>

                <select name="mois"
                        id="filtre_mois"
                        class="form-select">

                    <?php foreach ($mois_noms as $numero => $nom): ?>

                        <option value="<?= $numero ?>"
                            <?= $mois === $numero
                                ? "selected" : "" ?>>

                            <?= $nom ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6">

                <label for="filtre_annee">Année</label>

                <input type="number"
                       name="annee"
                       id="filtre_annee"
                       class="form-control"
                       min="2000"
                       max="2100"
                       value="<?= $annee ?>"
                       required>

            </div>

        </div>

        <button type="submit"
                class="btn btn-spendwise">

            Consulter

        </button>

    </form>

</div>


<!-- Formulaire de définition du budget -->

<div class="content-card">

    <h3>

        <?= $budget
            ? "Modifier mon budget"
            : "Définir mon budget" ?>

    </h3>

    <p class="text-muted">

        Période :
        <?= $mois_noms[$mois] . " " . $annee ?>

    </p>

    <form method="POST" action="budgets.php">

        <input type="hidden"
               name="csrf"
               value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

        <input type="hidden"
               name="mois"
               value="<?= $mois ?>">

        <input type="hidden"
               name="annee"
               value="<?= $annee ?>">

        <label for="montant_budget">

            Montant du budget (DH)

        </label>

        <input type="number"
               name="montant_budget"
               id="montant_budget"
               class="form-control"
               min="0.01"
               max="9999999999.99"
               step="0.01"
               placeholder="Ex : 5000"
               value="<?= $budget
                   ? htmlspecialchars($budget["montant_budget"])
                   : "" ?>"
               required>

        <button type="submit"
                class="btn btn-spendwise">

            <i class="bi bi-check-circle"></i>

            <?= $budget
                ? "Modifier le budget"
                : "Enregistrer le budget" ?>

        </button>

    </form>

</div>


<!-- Suivi budgétaire -->

<?php if ($budget): ?>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <p>Budget mensuel</p>

                <h3>

                    <?= number_format(
                        $montant_budget, 2, ",", " "
                    ) ?> DH

                </h3>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <p>Dépenses du mois</p>

                <h3 class="stat-expense">

                    <?= number_format(
                        $total_depenses, 2, ",", " "
                    ) ?> DH

                </h3>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <p>Budget restant</p>

                <h3 class="<?= $budget_restant < 0
                    ? "stat-expense" : "stat-income" ?>">

                    <?= number_format(
                        $budget_restant, 2, ",", " "
                    ) ?> DH

                </h3>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <p>Budget consommé</p>

                <h3>

                    <?= number_format(
                        $pourcentage, 1, ",", " "
                    ) ?> %

                </h3>

            </div>

        </div>

    </div>


    <!-- Barre de progression -->

    <div class="content-card">

        <h3>Progression du budget</h3>

        <div class="budget-progress-info">

            <span>

                <?= number_format(
                    $total_depenses, 2, ",", " "
                ) ?> DH dépensés

            </span>

            <strong>

                <?= number_format(
                    $pourcentage, 1, ",", " "
                ) ?> %

            </strong>

        </div>

        <div class="progress budget-progress">

            <div class="progress-bar bg-<?= $couleur ?>"
                 role="progressbar"
                 style="width: <?= min($pourcentage, 100) ?>%;"
                 aria-valuenow="<?= min($pourcentage, 100) ?>"
                 aria-valuemin="0"
                 aria-valuemax="100">

            </div>

        </div>

        <p class="text-muted mt-2">

            Limite :
            <?= number_format(
                $montant_budget, 2, ",", " "
            ) ?> DH

        </p>


        <!-- Avertissements -->

        <?php if ($pourcentage > 100): ?>

            <div class="alert alert-danger mt-3">

                <i class="bi bi-exclamation-triangle"></i>

                Attention ! Vous avez dépassé votre budget de

                <strong>

                    <?= number_format(
                        abs($budget_restant), 2, ",", " "
                    ) ?> DH.

                </strong>

            </div>

        <?php elseif ($budget_restant == 0): ?>

            <div class="alert alert-warning mt-3">

                Votre budget est entièrement consommé.

            </div>

        <?php elseif ($pourcentage >= 80): ?>

            <div class="alert alert-warning mt-3">

                Attention ! Vous approchez de votre limite budgétaire.

            </div>

        <?php else: ?>

            <div class="alert alert-success mt-3">

                <i class="bi bi-check-circle"></i>

                Votre budget est respecté.

            </div>

        <?php endif; ?>

    </div>

<?php else: ?>

    <div class="alert alert-info">

        Aucun budget n'a été défini pour cette période.

        Vos dépenses du mois sont de

        <strong>

            <?= number_format(
                $total_depenses, 2, ",", " "
            ) ?> DH.

        </strong>

    </div>

<?php endif; ?>


<!-- Historique -->

<div class="content-card">

    <h3>Historique de mes budgets</h3>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>Période</th>
                    <th>Budget</th>
                    <th>Dépenses</th>
                    <th>Restant</th>
                    <th>Situation</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php if (empty($historique)): ?>

                <tr>

                    <td colspan="6"
                        class="text-center text-muted">

                        Aucun budget enregistré.

                    </td>

                </tr>

            <?php endif; ?>

            <?php foreach ($historique as $ligne): ?>

                <?php

                $restant =
                    $ligne["montant_budget"] -
                    $ligne["depenses"];

                ?>

                <tr>

                    <td>

                        <?= $mois_noms[(int) $ligne["mois"]] ?>

                        <?= (int) $ligne["annee"] ?>

                    </td>

                    <td>

                        <?= number_format(
                            $ligne["montant_budget"],
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td class="amount-expense">

                        <?= number_format(
                            $ligne["depenses"],
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td class="<?= $restant < 0
                        ? "amount-expense"
                        : "amount-income" ?>">

                        <?= number_format(
                            $restant, 2, ",", " "
                        ) ?> DH

                    </td>

                    <td>

                        <?php if ($restant < 0): ?>

                            <span class="type-depense">

                                Dépassé

                            </span>

                        <?php else: ?>

                            <span class="type-revenu">

                                Respecté

                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <a href="budgets.php?mois=<?= (int)
                            $ligne["mois"] ?>&annee=<?= (int)
                            $ligne["annee"] ?>"

                           class="btn btn-outline-primary btn-sm">

                            Consulter / Modifier

                        </a>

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
