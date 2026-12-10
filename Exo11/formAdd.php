<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href ="style.css">
</head>
<body>
    <form action="addPerson.php" method="POST">
        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required><br>

        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required><br>

        <label for="form_points">Points:</label>
        <input type="number" step="any" name="valPoints" id="form_points" required><br>

        <button type="submit">Insérer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>