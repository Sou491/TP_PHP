<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST["nom"]);
    $age = trim($_POST["age"]);
    $email = trim($_POST["email"]);

    $erreurs = [];

    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Email invalide.";
    }

    if (!is_numeric($age) || $age < 1 || $age > 120) {
        $erreurs[] = "L'âge doit être entre 1 et 120.";
    }

    if (!empty($erreurs)) {
        foreach ($erreurs as $e) {
            echo $e . "<br>";
        }
        exit;
    }

    $nom = htmlspecialchars($nom);
    $email = htmlspecialchars($email);
    $age = htmlspecialchars($age);

    $_SESSION["nom"] = $nom;

    setcookie("nom", $nom, time() + 86400);

    echo "<h2>Bienvenue " . $_SESSION["nom"] . "</h2>";
    echo "Email : " . $email . "<br>";
    echo "Âge : " . $age . "<br>";

    if (isset($_COOKIE["nom"])) {
        echo "<br>Bon retour " . $_COOKIE["nom"];
    }

} else {
    echo "Accès interdit.";
}
?>