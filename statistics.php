
<?php

session_start();

// Vérifier si l'utilisateur est connecté

if (!isset($_SESSION["id_utilisateur"])) {

    header("Location: login.php");
    exit;

}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$pageTitle = "Statistiques financières";

// =====================================
// Année sélectionnée
// =====================================

$annee = (int) ($_GET["annee"] ?? date("Y"));

if ($annee < 2000 || $annee > 2100) {

    $annee = (int) date("Y");

}

// =====================================
// 1. Calcul des indicateurs financiers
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
        ), 0) AS depenses,

        COUNT(*) AS nombre_transactions

     FROM transactions

     WHERE id_utilisateur = ?
     AND YEAR(date_transaction) = ?"
);

$requete->execute([
    $id_utilisateur,
    $annee
]);

$totaux = $requete->fetch();

$total_revenus = (float) $totaux["revenus"];

$total_depenses = (float) $totaux["depenses"];

$solde = $total_revenus - $total_depenses;

$nombre_transactions =
    (int) $totaux["nombre_transactions"];

// =====================================
// 2. Dépenses par catégorie
// =====================================

$requete = $pdo->prepare(
    "SELECT

        c.nom_categorie,
        SUM(t.montant) AS total

     FROM transactions t

     INNER JOIN categories c
     ON t.id_categorie = c.id_categorie
     AND t.id_utilisateur = c.id_utilisateur

     WHERE t.id_utilisateur = ?
     AND t.type_transaction = 'depense'
     AND YEAR(t.date_transaction) = ?

     GROUP BY
        c.id_categorie,
        c.nom_categorie

     ORDER BY total DESC"
);

$requete->execute([
    $id_utilisateur,
    $annee
]);

$depenses_categories = $requete->fetchAll();

// Préparer les données du graphique

$noms_categories = [];

$montants_categories = [];

foreach ($depenses_categories as $ligne) {

    $noms_categories[] =
        $ligne["nom_categorie"];

    $montants_categories[] =
        (float) $ligne["total"];

}

// =====================================
// 3. Evolution mensuelle
// =====================================

$requete = $pdo->prepare(
    "SELECT

        MONTH(date_transaction) AS mois,

        SUM(
            CASE WHEN type_transaction = 'revenu'
            THEN montant ELSE 0 END
        ) AS revenus,

        SUM(
            CASE WHEN type_transaction = 'depense'
            THEN montant ELSE 0 END
        ) AS depenses

     FROM transactions

     WHERE id_utilisateur = ?
     AND YEAR(date_transaction) = ?

     GROUP BY MONTH(date_transaction)

     ORDER BY mois ASC"
);

$requete->execute([
    $id_utilisateur,
    $annee
]);

$evolution = $requete->fetchAll();

// Initialiser les 12 mois à zéro

$revenus_mensuels = array_fill(0, 12, 0);

$depenses_mensuelles = array_fill(0, 12, 0);

// Remplir les mois contenant des transactions

foreach ($evolution as $ligne) {

    $index = (int) $ligne["mois"] - 1;

    $revenus_mensuels[$index] =
        (float) $ligne["revenus"];

    $depenses_mensuelles[$index] =
        (float) $ligne["depenses"];

}

// =====================================
// 4. Personnel et professionnel
// =====================================

$requete = $pdo->prepare(
    "SELECT

        domaine,

        SUM(
            CASE WHEN type_transaction = 'revenu'
            THEN montant ELSE 0 END
        ) AS revenus,

        SUM(
            CASE WHEN type_transaction = 'depense'
            THEN montant ELSE 0 END
        ) AS depenses

     FROM transactions

     WHERE id_utilisateur = ?
     AND YEAR(date_transaction) = ?

     GROUP BY domaine"
);

$requete->execute([
    $id_utilisateur,
    $annee
]);

$domaines = $requete->fetchAll();

// Valeurs initiales

$revenus_personnels = 0;

$depenses_personnelles = 0;

$revenus_professionnels = 0;

$depenses_professionnelles = 0;

foreach ($domaines as $ligne) {

    if ($ligne["domaine"] === "personnel") {

        $revenus_personnels =
            (float) $ligne["revenus"];

        $depenses_personnelles =
            (float) $ligne["depenses"];

    }

    if ($ligne["domaine"] === "professionnel") {

        $revenus_professionnels =
            (float) $ligne["revenus"];

        $depenses_professionnelles =
            (float) $ligne["depenses"];

    }

}

// =====================================
// Préparer les données pour JavaScript
// =====================================

$donnees_graphiques = [

    "categories" => $noms_categories,

    "montantsCategories" => $montants_categories,

    "totalRevenus" => $total_revenus,

    "totalDepenses" => $total_depenses,

    "revenusMensuels" => $revenus_mensuels,

    "depensesMensuelles" => $depenses_mensuelles,

    "revenusDomaines" => [
        $revenus_personnels,
        $revenus_professionnels
    ],

    "depensesDomaines" => [
        $depenses_personnelles,
        $depenses_professionnelles
    ]

];

require __DIR__ . "/includes/header.php";

?>

<!-- Introduction -->

<div class="mb-4">

    <h3>Analyse de vos finances</h3>

    <p class="text-muted">

        Consultez l'évolution de vos revenus,
        de vos dépenses et de votre situation financière.

    </p>

</div>


<!-- Filtre annuel -->

<div class="content-card">

    <h3>

        <i class="bi bi-calendar"></i>

        Période d'analyse

    </h3>

    <form method="GET" action="statistics.php">

        <div class="row align-items-end">

            <div class="col-md-4">

                <label for="annee">
                    Année
                </label>

                <input type="number"
                       name="annee"
                       id="annee"
                       class="form-control"
                       min="2000"
                       max="2100"
                       value="<?= $annee ?>"
                       required>

            </div>

            <div class="col-md-4 mb-3">

                <button type="submit"
                        class="btn btn-spendwise">

                    Afficher les statistiques

                </button>

            </div>

        </div>

    </form>

</div>


<!-- Indicateurs financiers -->

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Revenus annuels</p>

            <h3 class="stat-income">

                <?= number_format(
                    $total_revenus, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Dépenses annuelles</p>

            <h3 class="stat-expense">

                <?= number_format(
                    $total_depenses, 2, ",", " "
                ) ?> DH

            </h3>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <p>Solde annuel</p>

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

            <p>Nombre de transactions</p>

            <h3><?= $nombre_transactions ?></h3>

        </div>

    </div>

</div>


<?php if ($nombre_transactions === 0): ?>

    <div class="alert alert-info">

        Aucune transaction enregistrée pour l'année
        <?= $annee ?>.

        <a href="transaction_form.php">

            Ajouter une transaction

        </a>

    </div>

<?php endif; ?>


<!-- Les graphiques -->

<div class="row g-4">

    <!-- Graphique 1 -->

    <div class="col-xl-6">

        <div class="content-card chart-card">

            <h3>Répartition des dépenses</h3>

            <p class="text-muted">

                Dépenses regroupées par catégorie.

            </p>

            <?php if (empty($noms_categories)): ?>

                <div class="chart-empty">

                    Aucune dépense pour cette période.

                </div>

            <?php else: ?>

                <div class="chart-container">

                    <canvas id="categoriesChart"></canvas>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- Graphique 2 -->

    <div class="col-xl-6">

        <div class="content-card chart-card">

            <h3>Revenus et dépenses</h3>

            <p class="text-muted">

                Comparaison des montants annuels.

            </p>

            <div class="chart-container">

                <canvas id="comparaisonChart"></canvas>

            </div>

        </div>

    </div>


    <!-- Graphique 3 -->

    <div class="col-12">

        <div class="content-card chart-card">

            <h3>Evolution financière mensuelle</h3>

            <p class="text-muted">

                Evolution des revenus et des dépenses
                durant l'année <?= $annee ?>.

            </p>

            <div class="chart-container chart-large">

                <canvas id="evolutionChart"></canvas>

            </div>

        </div>

    </div>


    <!-- Graphique 4 -->

    <div class="col-12">

        <div class="content-card chart-card">

            <h3>Personnel et professionnel</h3>

            <p class="text-muted">

                Comparaison des deux domaines financiers.

            </p>

            <div class="chart-container chart-large">

                <canvas id="domainesChart"></canvas>

            </div>

        </div>

    </div>

</div>


<!-- Tableau récapitulatif -->

<div class="content-card">

    <h3>Récapitulatif par domaine</h3>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>

                <tr>
                    <th>Domaine</th>
                    <th>Revenus</th>
                    <th>Dépenses</th>
                    <th>Solde</th>
                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>Personnel</td>

                    <td class="amount-income">

                        <?= number_format(
                            $revenus_personnels,
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td class="amount-expense">

                        <?= number_format(
                            $depenses_personnelles,
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td>

                        <?= number_format(
                            $revenus_personnels -
                            $depenses_personnelles,
                            2, ",", " "
                        ) ?> DH

                    </td>

                </tr>

                <tr>

                    <td>Professionnel</td>

                    <td class="amount-income">

                        <?= number_format(
                            $revenus_professionnels,
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td class="amount-expense">

                        <?= number_format(
                            $depenses_professionnelles,
                            2, ",", " "
                        ) ?> DH

                    </td>

                    <td>

                        <?= number_format(
                            $revenus_professionnels -
                            $depenses_professionnelles,
                            2, ",", " "
                        ) ?> DH

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>


<!-- Bibliothèque Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js">
</script>


<!-- Transmission des données PHP à JavaScript -->

<script>

    window.spendwiseCharts = <?= json_encode(
        $donnees_graphiques,
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT |
        JSON_INVALID_UTF8_SUBSTITUTE
    ) ?>;

</script>


<?php

require __DIR__ . "/includes/footer.php";

?>
