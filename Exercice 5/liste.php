<?php

session_start();

if (!isset($_SESSION["nom"])) {

    die("Accès refusé");
}

require 'connexion.php';

echo "<h2>Bienvenue " . $_SESSION["nom"] . "</h2>";

$sql = "SELECT nom, email, age FROM utilisateurs";

$resultat = $pdo->query($sql);

foreach($resultat as $user) {

    echo "Nom : " . $user["nom"] . "<br>";
    echo "Email : " . $user["email"] . "<br>";
    echo "Âge : " . $user["age"] . "<br><br>";
}

?>

<a href="logout.php">Déconnexion</a>