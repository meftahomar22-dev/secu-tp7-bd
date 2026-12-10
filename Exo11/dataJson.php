<?php
header("Content-Type: application/json; charset=utf-8");

$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;
$pdo = new PDO($dsn, $user, $password);
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($persons, JSON_PRETTY_PRINT);
?>