
<?php

session_start();

// Vérifier si l'utilisateur est connecté

if (!isset($_SESSION["id_utilisateur"])) {

    header("Location: login.php");
    exit;

}

require_once __DIR__ . "/config/database.php";

$id_utilisateur = $_SESSION["id_utilisateur"];

$pageTitle = "Gestion des catégories";

$erreur = "";

$succes = $_SESSION["message_categorie"] ?? "";

unset($_SESSION["message_categorie"]);

$categorie_modifier = null;

// ===================================
// Traitement des formulaires POST
// ===================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // Vérification du jeton de sécurité

    if (!hash_equals(
        $_SESSION["csrf"],
        $_POST["csrf"] ?? ""
    )) {

        http_response_code(403);
        exit("Requête non autorisée.");

    }

    // ===================================
    // CREATE et UPDATE
    // ===================================

    if ($action === "ajouter" ||
        $action === "modifier") {

        $nom = trim($_POST["nom_categorie"] ?? "");

        $type = $_POST["type_categorie"] ?? "";

        $id = (int) ($_POST["id_categorie"] ?? 0);

        if (empty($nom)) {

            $erreur = "Veuillez saisir un nom.";

        } elseif (mb_strlen($nom) > 50) {

            $erreur = "Le nom ne doit pas dépasser 50 caractères.";

        } elseif (!in_array(
            $type,
            ["depense", "revenu"],
            true
        )) {

            $erreur = "Type de catégorie invalide.";

        } else {

            try {

                // CREATE : ajouter une catégorie

                if ($action === "ajouter") {

                    $requete = $pdo->prepare(
                        "INSERT INTO categories
                         (nom_categorie, type_categorie,
                          id_utilisateur)
                         VALUES (?, ?, ?)"
                    );

                    $requete->execute([
                        $nom,
                        $type,
                        $id_utilisateur
                    ]);

                    $_SESSION["message_categorie"] =
                        "Catégorie ajoutée avec succès.";

                }

                // UPDATE : modifier une catégorie

                if ($action === "modifier") {

                    // Vérifier le propriétaire

                    $requete = $pdo->prepare(
                        "SELECT id_categorie
                         FROM categories
                         WHERE id_categorie = ?
                         AND id_utilisateur = ?"
                    );

                    $requete->execute([
                        $id,
                        $id_utilisateur
                    ]);

                    if (!$requete->fetch()) {

                        throw new RuntimeException(
                            "Catégorie introuvable."
                        );

                    }

                    $requete = $pdo->prepare(
                        "UPDATE categories
                         SET nom_categorie = ?,
                             type_categorie = ?
                         WHERE id_categorie = ?
                         AND id_utilisateur = ?"
                    );

                    $requete->execute([
                        $nom,
                        $type,
                        $id,
                        $id_utilisateur
                    ]);

                    $_SESSION["message_categorie"] =
                        "Catégorie modifiée avec succès.";

                }

                header("Location: categories.php");
                exit;

            } catch (PDOException $e) {

                if ($e->getCode() === "23000") {

                    $erreur =
                        "Modification impossible : cette catégorie est liée à des transactions.";

                } else {

                    $erreur =
                        "Une erreur est survenue.";

                }

            } catch (RuntimeException $e) {

                $erreur = "Catégorie introuvable.";

            }

        }

        if ($action === "modifier") {

            $categorie_modifier = [
                "id_categorie" => $id,
                "nom_categorie" => $nom,
                "type_categorie" => $type
            ];

        }

    }

    // ===================================
    // DELETE : supprimer une catégorie
    // ===================================

    if ($action === "supprimer") {

        $id = (int) ($_POST["id_categorie"] ?? 0);

        // Vérifier si la catégorie est utilisée

        $requete = $pdo->prepare(
            "SELECT COUNT(*)
             FROM transactions
             WHERE id_categorie = ?
             AND id_utilisateur = ?"
        );

        $requete->execute([
            $id,
            $id_utilisateur
        ]);

        $nombre = $requete->fetchColumn();

        if ($nombre > 0) {

            $erreur =
                "Impossible de supprimer cette catégorie : elle est utilisée par des transactions.";

        } else {

            try {

                $requete = $pdo->prepare(
                    "DELETE FROM categories
                     WHERE id_categorie = ?
                     AND id_utilisateur = ?"
                );

                $requete->execute([
                    $id,
                    $id_utilisateur
                ]);

                if ($requete->rowCount() > 0) {

                    $_SESSION["message_categorie"] =
                        "Catégorie supprimée avec succès.";

                    header("Location: categories.php");
                    exit;

                } else {

                    $erreur = "Catégorie introuvable.";

                }

            } catch (PDOException $e) {

                $erreur =
                    "Impossible de supprimer cette catégorie.";

            }

        }

    }

}

// ===================================
// Récupérer une catégorie à modifier
// ===================================

if (isset($_GET["modifier"]) &&
    $_SERVER["REQUEST_METHOD"] === "GET") {

    $id = (int) $_GET["modifier"];

    $requete = $pdo->prepare(
        "SELECT *
         FROM categories
         WHERE id_categorie = ?
         AND id_utilisateur = ?"
    );

    $requete->execute([
        $id,
        $id_utilisateur
    ]);

    $categorie_modifier = $requete->fetch();

    if (!$categorie_modifier) {

        $categorie_modifier = null;

        $erreur = "Catégorie introuvable.";

    }

}

// ===================================
// READ : afficher les catégories
// ===================================

$requete = $pdo->prepare(
    "SELECT *
     FROM categories
     WHERE id_utilisateur = ?
     ORDER BY nom_categorie ASC"
);

$requete->execute([$id_utilisateur]);

$categories = $requete->fetchAll();

require __DIR__ . "/includes/header.php";

?>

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


<!-- Formulaire d'ajout ou de modification -->

<div class="content-card">

    <h3>

        <?php if ($categorie_modifier): ?>

            Modifier une catégorie

        <?php else: ?>

            Ajouter une catégorie

        <?php endif; ?>

    </h3>

    <form method="POST" action="categories.php">

        <input type="hidden"
               name="csrf"
               value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

        <input type="hidden"
               name="action"
               value="<?= $categorie_modifier
                   ? 'modifier' : 'ajouter' ?>">

        <?php if ($categorie_modifier): ?>

            <input type="hidden"
                   name="id_categorie"
                   value="<?= (int)
                       $categorie_modifier["id_categorie"] ?>">

        <?php endif; ?>

        <div class="row">

            <!-- Nom -->

            <div class="col-md-6">

                <label for="nom_categorie">
                    Nom de la catégorie
                </label>

                <input type="text"
                       class="form-control"
                       name="nom_categorie"
                       id="nom_categorie"
                       placeholder="Ex : Alimentation"
                       maxlength="50"
                       value="<?= htmlspecialchars(
                           $categorie_modifier["nom_categorie"]
                           ?? ""
                       ) ?>"
                       required>

            </div>

            <!-- Type -->

            <div class="col-md-6">

                <label for="type_categorie">
                    Type de catégorie
                </label>

                <select class="form-select"
                        name="type_categorie"
                        id="type_categorie"
                        required>

                    <option value="depense"
                        <?= ($categorie_modifier["type_categorie"]
                             ?? "") === "depense"
                             ? "selected" : "" ?>>

                        Dépense

                    </option>

                    <option value="revenu"
                        <?= ($categorie_modifier["type_categorie"]
                             ?? "") === "revenu"
                             ? "selected" : "" ?>>

                        Revenu

                    </option>

                </select>

            </div>

        </div>

        <button type="submit"
                class="btn btn-spendwise">

            <?= $categorie_modifier
                ? "Enregistrer la modification"
                : "Ajouter la catégorie" ?>

        </button>

        <?php if ($categorie_modifier): ?>

            <a href="categories.php"
               class="btn btn-secondary">

                Annuler

            </a>

        <?php endif; ?>

    </form>

</div>


<!-- Liste des catégories -->

<div class="content-card">

    <h3>Mes catégories</h3>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (empty($categories)): ?>

                <tr>

                    <td colspan="4"
                        class="text-center text-muted">

                        Aucune catégorie enregistrée.

                    </td>

                </tr>

            <?php endif; ?>

            <?php foreach ($categories as $categorie): ?>

                <tr>

                    <td>

                        <?= (int) $categorie["id_categorie"] ?>

                    </td>

                    <td>

                        <?= htmlspecialchars(
                            $categorie["nom_categorie"]
                        ) ?>

                    </td>

                    <td>

                        <?php if (
                            $categorie["type_categorie"]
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

                    <td>

                        <!-- Modifier -->

                        <a class="btn btn-outline-primary btn-sm"
                           href="categories.php?modifier=<?= (int)
                               $categorie["id_categorie"] ?>">

                            <i class="bi bi-pencil"></i>

                            Modifier

                        </a>

                        <!-- Supprimer -->

                        <form method="POST"
                              action="categories.php"
                              class="d-inline"
                              onsubmit="return confirm(
                              'Voulez-vous supprimer cette catégorie ?'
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
                                   name="id_categorie"
                                   value="<?= (int)
                                       $categorie["id_categorie"] ?>">

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">

                                <i class="bi bi-trash"></i>

                                Supprimer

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
