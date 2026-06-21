<?php
require 'PDO.php';
$sql = "SELECT * FROM utilisateurs";
$resultat = $pdo->query($sql);
foreach($resultat as $user) {
    echo "Nom : " . $user["nom"];
}
?>