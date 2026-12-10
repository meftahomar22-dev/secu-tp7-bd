<?php
//On précise notre configuration pour le connecteur (Slide 80)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d’une instance de la classe PDO (Slide 82)
$pdo = new PDO($dsn, $user, $password);

// Construire la requête (Slide 83)
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");

// Recuperer les resultats (Slide 84)
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalRows = count($rows);
$totalPoints = 0;
foreach ($rows as $r) {
    $totalPoints += (float)$r['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="formDelete.php" method="POST">
        <div id="container_btn">
                    <a href="formAdd.php"><button type="button" class="btn-add">Ajouter</button></a>
                    <button type="submit" class="btn-del">Supprimer</button>
                    <a href="formUpdate.php"><button type="button" class="btn-edt">Modifier</button></a>
                    <a href="dataJson.php"><button type="button" class="btn-consol">Console Tableau</button></a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nom']; ?></td>
                    <td><?php echo $row['prenom']; ?></td>
                    <td><?php echo $row['points']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <p><?php echo $totalRows; ?> ligne(s) | Total point(s) = <?php echo $totalPoints; ?></p>
    </form>
</body>
</html>