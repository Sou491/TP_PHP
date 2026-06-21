<?php
session_start();

// Connexion PDO
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "gestion_users";

try {
    $pdo = new PDO(
        "mysql:host=$serveur;dbname=$base;charset=utf8",
        $utilisateur,
        $motdepasse
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupération des données
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

} else {
    die("Accès interdit");
}

// Chercher utilisateur
$sql = "SELECT * FROM utilisateurs WHERE email = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$email]);

$user = $requete->fetch();

if ($user && password_verify($password, $user["password"])) {

    $_SESSION["nom"] = $user["nom"];

    echo "Bienvenue " . $_SESSION["nom"] . "<br><br>";
    echo "<a href='liste.php'>Voir la liste des utilisateurs</a>";

} else {

    echo "Email ou mot de passe incorrect";
}
?>