<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-page">

    <!-- on envoie le numéro de la ligne à supprimer vers deletePerson.php en POST -->
    <form action="deletePerson.php" method="post">
        <p>
            <label for="id">ID:</label>
            <input type="number" id="id" name="id" min="1" required>
        </p>

        <button type="submit" class="btn btn-blue">Supprimer</button>
        <a href="index.php" class="btn btn-blue">Annuler</a>
    </form>

</div>
</body>
</html>
