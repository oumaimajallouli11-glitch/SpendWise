
<?php

session_start();
require_once __DIR__ . "/config/database.php";

$erreur = "";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {

        $erreur = "Requête invalide.";

    } elseif (empty($nom) || empty($prenom) ||
        empty($email) || empty($mot_de_passe)) {

        $erreur = "Veuillez remplir tous les champs.";

    } elseif (strlen($nom) > 50 ||
              strlen($prenom) > 50 ||
              strlen($email) > 150) {

        $erreur = "Informations trop longues.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erreur = "Adresse email invalide.";

    } elseif (strlen($mot_de_passe) < 8 ||
              strlen($mot_de_passe) > 72) {

        $erreur = "Le mot de passe doit contenir entre 8 et 72 octets.";

    } elseif ($mot_de_passe !== $confirmation) {

        $erreur = "Les mots de passe ne correspondent pas.";

    } else {

        // Vérifier si l'email existe déjà

        $requete = $pdo->prepare(
            "SELECT id_utilisateur
             FROM utilisateurs
             WHERE email = ?"
        );

        $requete->execute([$email]);

        if ($requete->fetch()) {

            $erreur = "Cette adresse email est déjà utilisée.";

        } else {

            // Sécuriser le mot de passe

            $password_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            // Ajouter l'utilisateur à la base

            $requete = $pdo->prepare(
                "INSERT INTO utilisateurs
                (nom, prenom, email, mot_de_passe)
                VALUES (?, ?, ?, ?)"
            );

            try {

                $requete->execute([
                    $nom,
                    $prenom,
                    $email,
                    $password_hash
                ]);

                $_SESSION["inscription_reussie"] = true;

                header("Location: login.php");
                exit;

            } catch (PDOException $e) {

                $erreur = "Impossible de créer le compte.";

            }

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

    <title>Inscription | SpendWise</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>

<div class="auth-container">

    <section class="auth-brand">

        <div class="brand-logo">
            Spend<span>Wise</span>
        </div>

        <h1>Construisez votre avenir financier.</h1>

        <p>
            Gérez vos dépenses personnelles
            et professionnelles.
        </p>

    </section>

    <main class="auth-content">

        <div class="auth-form">

            <h2>Créer un compte</h2>

            <p class="auth-subtitle">
                Bienvenue sur SpendWise.
            </p>

            <?php if ($erreur !== ""): ?>

                <div class="alert-error">

                    <?= htmlspecialchars($erreur) ?>

                </div>

            <?php endif; ?>

            <form method="POST" id="registerForm">

                <input type="hidden" name="csrf"
                       value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

                <label for="nom">Nom</label>

                <input type="text"
                       id="nom"
                       name="nom"
                       placeholder="Votre nom"
                       maxlength="50"
                       required>

                <label for="prenom">Prénom</label>

                <input type="text"
                       id="prenom"
                       name="prenom"
                       placeholder="Votre prénom"
                       maxlength="50"
                       required>

                <label for="email">Adresse email</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="exemple@email.com"
                       maxlength="150"
                       required>

                <label for="mot_de_passe">
                    Mot de passe
                </label>

                <input type="password"
                       name="mot_de_passe"
                       id="mot_de_passe"
                       minlength="8"
                       autocomplete="new-password"
                       required>

                <label for="confirmation">
                    Confirmer le mot de passe
                </label>

                <input type="password"
                       name="confirmation"
                       id="confirmation"
                       autocomplete="new-password"
                       required>

                <label class="show-password">

                    <input type="checkbox"
                           id="showPassword">

                    Afficher les mots de passe

                </label>

                <div id="formError"
                     class="alert-error"
                     hidden>
                </div>

                <button type="submit"
                        class="btn-spendwise">

                    Créer mon compte

                </button>

            </form>

            <p class="auth-bottom">

                Déjà inscrit ?

                <a href="login.php">
                    Se connecter
                </a>

            </p>

        </div>

    </main>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>
