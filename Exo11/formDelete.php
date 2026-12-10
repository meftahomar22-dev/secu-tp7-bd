<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href ="style.css">
</head>
<body>
    <form action="deletePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id" required><br>

        <button type="submit">Supprimer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>