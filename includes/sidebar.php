
<?php

$pageActuelle = basename($_SERVER["SCRIPT_NAME"]);
if ($pageActuelle === "transaction_form.php") {
    $pageActuelle = "transactions.php";
}
?>

<aside class="sidebar">

    <div class="sidebar-logo">

        <i class="bi bi-wallet2"></i>

        Spend<span>Wise</span>

    </div>

    <p class="menu-title">MENU PRINCIPAL</p>

    <nav class="sidebar-menu">

        <a href="dashboard.php"
           class="<?= $pageActuelle === 'dashboard.php'
               ? 'active' : '' ?>">

            <i class="bi bi-grid"></i>

            Tableau de bord

        </a>

        <a href="transactions.php"
           class="<?= $pageActuelle === 'transactions.php'
               ? 'active' : '' ?>">

            <i class="bi bi-arrow-left-right"></i>

            Transactions

        </a>

        <a href="categories.php"
           class="<?= $pageActuelle === 'categories.php'
               ? 'active' : '' ?>">

            <i class="bi bi-tags"></i>

            Catégories

        </a>

        <a href="budgets.php"
           class="<?= $pageActuelle === 'budgets.php'
               ? 'active' : '' ?>">

            <i class="bi bi-wallet"></i>

            Budgets

        </a>

        <a href="statistics.php"
           class="<?= $pageActuelle === 'statistics.php'
               ? 'active' : '' ?>">

            <i class="bi bi-bar-chart"></i>

            Statistiques

        </a>

    </nav>

    <div class="sidebar-bottom">

        <form action="logout.php" method="POST">

            <input type="hidden"
                   name="csrf"
                   value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

            <button type="submit"
                    class="logout-button">

                <i class="bi bi-box-arrow-right"></i>

                Déconnexion

            </button>

        </form>

    </div>

</aside>
