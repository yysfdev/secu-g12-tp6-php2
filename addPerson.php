<?php
// on rouvre la session pour retrouver le tableau $persons
session_start();

// On vérifie que la page a bien été appelée par le formulaire (POST)
// $_SERVER : slide 77
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs envoyés par formAdd.php avec $_POST (slides 91-93)
    // trim enlève les espaces au début et à la fin (slide 130)
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);

    // les points arrivent en texte, je les convertis en entier (casting : slide 62)
    $points = (int) $_POST['points'];

    // on n'ajoute que si nom et prénom ne sont pas vides
    if ($nom != "" && $prenom != "") {
        // ajout d'une nouvelle ligne à la fin du tableau (array_push : slide 65)
        array_push($_SESSION['persons'], [
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => $points
        ]);
    }
}

// retour à la page d'accueil (redirection demandée dans l'énoncé du TP, slide 8)
header('Location: index.php');
exit;
