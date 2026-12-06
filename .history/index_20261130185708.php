<?php
// Les sessions (slide 125) : je démarre la session tout en haut, avant le HTML,
// pour garder le tableau d'une page à l'autre
session_start();

// $persons est un tableau associatif (slide 64) : nom, prenom, points
// On le remplit seulement la première fois, après on récupère celui de la session
// (isset : slide 130, condition if : slide 67)
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}
$persons = $_SESSION['persons'];

// nombre de lignes (count : slide 65)
$lignes = count($persons);

// total des points : on additionne dans une boucle foreach (slide 69)
$points = 0;
foreach ($persons as $p) {
    $points = $points + $p['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <table>
        <tr>
            <th>N°</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
            <th>Select</th>
        </tr>

        <?php
        // PHP mélangé avec du HTML (slides 27-28) : une ligne <tr> par personne
        // $i commence à 0 donc je fais $i + 1 pour le numéro
        foreach ($persons as $i => $p) {
        ?>
        <tr class="row">
            <td class="col_number"><?php echo $i + 1; ?></td>
            <td class="col_text"><?php echo htmlspecialchars($p['nom']); ?></td>
            <td class="col_text"><?php echo htmlspecialchars($p['prenom']); ?></td>
            <td class="col_number"><?php echo $p['points']; ?></td>
            <td class="col_chkbox"><input type="checkbox"></td>
        </tr>
        <?php
        } // fin du foreach
        ?>
    </table>

    <!-- résumé du tableau -->
    <div class="resume">
        <span id="p1"><?php echo $lignes; ?> ligne(s)</span>
        <span id="p3">Total point(s)= <?php echo $points; ?></span>
    </div>

    <!-- boutons de contrôle -->
    <div class="boutons">
        <a href="dataJson.php" class="btn btn-console">Console Tableau</a>
        <a href="formDelete.php" class="btn btn-delete">Supprimer</a>
        <a href="formAdd.php" class="btn btn-add">Ajouter</a>
    </div>

</div>
</body>
</html>
