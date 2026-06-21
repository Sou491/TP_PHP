<?php
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$basededonnees = "gestion_utilisateurs";
try {
    $pdo = new PDO(
        "mysql:host=$serveur;dbname=$basededonnees",
        $utilisateur,
        $motdepasse
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie";
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>