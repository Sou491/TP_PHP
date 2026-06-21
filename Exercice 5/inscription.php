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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);
    $password = trim($_POST["password"]);

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs (nom, email, age, password)
            VALUES (?, ?, ?, ?)";

    $requete = $pdo->prepare($sql);

    $requete->execute([$nom, $email, $age, $passwordHash]);

    echo "Inscription réussie";
}
?>