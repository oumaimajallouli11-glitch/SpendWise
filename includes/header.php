
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($pageTitle ?? "SpendWise") ?>
        | SpendWise
    </title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Notre CSS -->
    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>

<div class="app-layout">

    <?php require __DIR__ . "/sidebar.php"; ?>

    <main class="main-content">

        <header class="top-header">

            <h2>
                <?= htmlspecialchars($pageTitle ?? "SpendWise") ?>
            </h2>

            <div class="user-profile">

                <i class="bi bi-person-circle"></i>

                <?= htmlspecialchars(
                    $_SESSION["prenom"] . " " .
                    $_SESSION["nom"]
                ) ?>

            </div>

        </header>

        <div class="page-content">
