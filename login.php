
<?php

session_start();
require_once __DIR__ . "/config/database.php";

$erreur = "";

if (isset($_SESSION["id_utilisateur"])) {

    header("Location: dashboard.php");
    exit;

}

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {

        $erreur = "Requête invalide.";

    } else {

        $requete = $pdo->prepare(
            "SELECT * FROM utilisateurs
             WHERE email = ?"
        );

        $requete->execute([$email]);

        $utilisateur = $requete->fetch();

        if ($utilisateur && password_verify(
            $mot_de_passe,
            $utilisateur["mot_de_passe"]
        )) {

            session_regenerate_id(true);

            $_SESSION["id_utilisateur"] =
                $utilisateur["id_utilisateur"];

            $_SESSION["nom"] = $utilisateur["nom"];

            $_SESSION["prenom"] = $utilisateur["prenom"];

            $_SESSION["csrf"] = bin2hex(random_bytes(32));

            header("Location: dashboard.php");
            exit;

        } else {

            $erreur = "Email ou mot de passe incorrect.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Connexion | SpendWise</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>

<div class="auth-container">

    <section class="auth-brand">

        <div class="brand-logo">
            Spend<span>Wise</span>
        </div>

        <h1>Prenez le contrôle de vos finances.</h1>

        <p>
            Suivez vos dépenses, vos revenus
            et vos budgets en toute simplicité.
        </p>

    </section>

    <main class="auth-content">

        <div class="auth-form">

            <h2>Connexion</h2>

            <p class="auth-subtitle">
                Accédez à votre espace personnel.
            </p>

            <?php if (!empty($_SESSION["inscription_reussie"])): ?>

                <div class="alert-success">

                    Compte créé avec succès.
                    Vous pouvez vous connecter.

                </div>

                <?php unset($_SESSION["inscription_reussie"]); ?>

            <?php endif; ?>

            <?php if ($erreur !== ""): ?>

                <div class="alert-error">

                    <?= htmlspecialchars($erreur) ?>

                </div>

            <?php endif; ?>

            <form method="POST" id="loginForm">

                <input type="hidden" name="csrf"
                       value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

                <label for="email">Adresse email</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="exemple@email.com"
                       autocomplete="email"
                       required>

                <label for="mot_de_passe">
                    Mot de passe
                </label>

                <input type="password"
                       name="mot_de_passe"
                       id="mot_de_passe"
                       placeholder="Votre mot de passe"
                       autocomplete="current-password"
                       required>

                <label class="show-password">

                    <input type="checkbox"
                           id="showPassword">

                    Afficher le mot de passe

                </label>

                <button type="submit"
                        class="btn-spendwise">

                    Se connecter

                </button>

            </form>

            <p class="auth-bottom">

                Pas encore de compte ?

                <a href="register.php">
                    S'inscrire
                </a>

            </p>

        </div>

    </main>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>
