
<?php
date_default_timezone_set("Africa/Casablanca");


$host = "localhost";
$dbname = "spendwise";
$username = "root";
$password = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );
    $pdo->setAttribute(
    PDO::ATTR_EMULATE_PREPARES,
    false
);

} catch (PDOException $e) {

    exit("Erreur de connexion à la base de données.");

}
date_default_timezone_set("Africa/Casablanca");