<?php
// Recuperer les valeurs du formulaire (Slide 98)
$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

//On précise notre configuration pour le connecteur (Slide 80)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d’une instance de la classe PDO (Slide 82)
$pdo = new PDO($dsn, $user, $password);

// Construire la requete parametree (Slide 98)
$sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
$stmt = $pdo->prepare($sql);

// Execution de la requete (Slide 98)
$stmt->execute([
    ":id" => $id,
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points
]);

header("Location: index.php");
exit;
?>