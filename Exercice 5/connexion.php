<?php

$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "gestion_users";

try {

    $pdo = new PDO(
        "mysql:host=$serveur;dbname=$base",
        $utilisateur,
        $motdepasse
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {

    die("Erreur : " . $e->getMessage());
}

?>