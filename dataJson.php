<?php
session_start();

// on récupère le tableau depuis la session
// (s'il n'existe pas encore, on prend un tableau vide)
if (isset($_SESSION['persons'])) {
    $persons = $_SESSION['persons'];
} else {
    $persons = [];
}

// mêmes calculs que dans index.php
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}

// Encodage JSON des 3 variables (json_encode : slide 131)
// JSON_PRETTY_PRINT sert à avoir un affichage lisible
$json = json_encode([
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-page">

    <!-- les balises <pre> gardent les retours à la ligne du JSON -->
    <pre><?php echo $json; ?></pre>

    <a href="index.php" class="btn btn-blue">Retour</a>

</div>
</body>
</html>
