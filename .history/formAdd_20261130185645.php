<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-page">

    <!-- Les données partent en POST vers addPerson.php (slides 91-92).
         Les name (nom, prenom, points) sont ceux demandés dans le TP -->
    <form action="addPerson.php" method="post">
        <p>
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" required>
        </p>
        <p>
            <label for="prenom">Prénom:</label>
            <input type="text" id="prenom" name="prenom" required>
        </p>
        <p>
            <label for="points">Points:</label>
            <input type="number" id="points" name="points" required>
        </p>

        <button type="submit" class="btn btn-blue">Ajouter</button>
        <!-- Annuler : on revient simplement sur index.php sans rien envoyer -->
        <a href="index.php" class="btn btn-blue">Annuler</a>
    </form>

</div>
</body>
</html>
