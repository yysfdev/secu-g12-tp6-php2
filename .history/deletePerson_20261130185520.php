<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // numéro de ligne saisi dans formDelete.php, converti en entier
    $id = (int) $_POST['id'];

    // le numéro affiché commence à 1 mais le tableau commence à 0
    $position = $id - 1;

    // on supprime seulement si le numéro existe vraiment dans le tableau
    if ($position >= 0 && $position < count($_SESSION['persons'])) {
        // array_splice enlève 1 élément à la position voulue (slide 65)
        // et remet les indices à jour, donc les numéros restent 1, 2, 3...
        array_splice($_SESSION['persons'], $position, 1);
    }
}

// retour à index.php
header('Location: index.php');
exit;
