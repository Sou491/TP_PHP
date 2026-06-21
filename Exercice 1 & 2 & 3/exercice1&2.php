
<?php
    echo htmlspecialchars("<h1> Bonjour mes amis</h1>");
?>

<br>
<br>

<?php
$ch1 = "Chat";
$ch2 = "Cheval";

if (strcmp($ch1, $ch2) < 0) {
    echo "L'ordre alphabétique est : " . $ch1 . " puis " . $ch2;
}
elseif (strcmp($ch1, $ch2) > 0) {
    echo "L'ordre alphabétique est : " . $ch2 . " puis " . $ch1;
}
else {
    echo "Les deux chaînes sont identiques.";
}
?>

<br>
<br>

<?php
function validerURL($url) {

    if (filter_var($url, FILTER_VALIDATE_URL) &&
        (str_starts_with($url, "http://") ||
         str_starts_with($url, "https://") ||
         str_starts_with($url, "ftp://"))) {

        return "cet URL ($url) est valide";
    } else {
        return "cet URL ($url) est invalide";
    }
}

echo validerURL("https://www.google.com");
echo" <br>";
echo validerURL("sm://www.google.com");
?>

<br>
<br>

<?php
$age = "190";

if (preg_match("/^[0-9]{1,2}$/", $age)) {
    echo "l'Âge ($age) est valide";
} else {
    echo "l'Âge ($age) est invalide";
}
?>

<br>
<br>

<?php
$chaine = "Bonjour, le langage PHP est \n populaire \n pour le développement web";

echo ("la chaine avant : ($chaine)");
echo "<br>";
echo "<br>";
echo str_replace("\n", "<br />", $chaine);
?>

<br>
<br>

<?php
$chaine = "Bonjour, le langage PHP est \n populaire \n pour le développement web";

echo preg_replace("/\n/", "<br />", $chaine);
?>

<br>
<br>

<?php
$eleves = [
    "Ali" => 14,
    "Sara" => 18,
    "Youssef" => 12,
    "Imane" => 16
];

echo "=== Tableau original ===<br>";
print_r($eleves);
echo "<br><br>";


$triCroissant = $eleves;
asort($triCroissant);

echo "=== Tri par notes croissantes ===<br>";
print_r($triCroissant);
echo "<br><br>";


$triDecroissant = $eleves;
arsort($triDecroissant);

echo "=== Tri par notes décroissantes ===<br>";
print_r($triDecroissant);
echo "<br><br>";

$triNom = $eleves;
ksort($triNom);

echo "=== Tri par noms alphabétiques ===<br>";
print_r($triNom);

?>

<br>
<br>


<?php
$personnes = [
    "MATBOUE" => ["Souhaila", "Casablanca", 25],
    "ALAMI"    => ["Amal", "Tetouan", 32],
    "ALAOUI"    => ["Salwa", "Rabat", 19],
    "CHAFAI"    => ["Amine", "Agadir", 27]
];

print_r($personnes);
?>



<?php
$personnes = [
    "MATBOUE" => [
        "prenom" => "Souhaila",
        "ville"  => "Casablanca",
        "age"    => 25
    ],
    "ALAMI" => [
        "prenom" => "Amal",
        "ville"  => "Tetouan",
        "age"    => 32
    ],
    "ALAOUI" => [
        "prenom" => "Salwa",
        "ville"  => "Rabat",
        "age"    => 19
    ],
    "CHAFAI" => [
        "prenom" => "Amine",
        "ville"  => "Agadir",
        "age"    => 27
    ]
];

foreach ($personnes as $nom => $info) {
    echo "Nom : $nom<br>";
    echo "Prénom : " . $info["prenom"] . "<br>";
    echo "Ville : " . $info["ville"] . "<br>";
    echo "Âge : " . $info["age"] . "<br><br>"; 
}
?>
