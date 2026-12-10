<?php
// Recuperer les valeurs du formulaire (Slide 103)
$id = $_POST["valId"];

// Configuration de la connection au SGBD (Slide 103)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name (DSN) (Slide 103)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;
$pdo = new PDO($dsn, $user, $password);

// Construire la requete parametree (Slide 103)
$sql = "DELETE FROM person WHERE id = :id";
$stmt = $pdo->prepare($sql);

// Execution de la requete (Slide 103)
$stmt->execute([":id" => $id]);

header("Location: index.php");
exit;
?>