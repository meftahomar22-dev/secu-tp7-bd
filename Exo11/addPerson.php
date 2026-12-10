<?php

// Recuperer les valeurs du formulaire (Slide 91)
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Configuration de la connection au SGBD (Slide 80)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name (DSN) (Slide 91)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;
$pdo = new PDO($dsn, $user, $password);
// Construire la requete parametree (Slide 93)
$sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Execution de la requete (Slide 91)
$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points
]);

// (Slide 93)
header("Location: index.php");
exit;
?>