<?php
//On précise notre configuration pour le connecteur (Slide 80)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;
$pdo = new PDO($dsn, $user, $password);

$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
        </tr>

        // Recuperer et afficher les resultats (Slide 84)
        <?php
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nom']; ?></td>
            <td><?php echo $row['prenom']; ?></td>
            <td><?php echo $row['points']; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>