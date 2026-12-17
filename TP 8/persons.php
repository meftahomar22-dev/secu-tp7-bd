<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;
$pdo = new PDO($dsn, $user, $password);

// Récupérer la méthode de la requête et l'URL
$requestMethod = $_SERVER['REQUEST_METHOD'];
$request = $_SERVER['REQUEST_URI'];

switch ($requestMethod) {
    case 'GET':
        // Requête GET : récupérer la liste des personnes
        $stmt = $pdo->query("SELECT * from person");
        $data = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case 'POST':
        // Requête POST : ajouter une personne
        $nom = $_POST['valNom'];
        $prenom = $_POST['valPrenom'];
        $points = $_POST['valPoints'];

        $stmt = $pdo->query("SELECT max(id) FROM person");
        $max_ID = $stmt->fetch(PDO::FETCH_ASSOC)['max(id)'];
        $new_ID = $max_ID + 1;

        $stmt = $pdo->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$new_ID, $nom, $prenom, $points]);

        http_response_code(201);
        echo json_encode([['id' => $new_ID]]);
        break;

    case 'DELETE':
        // Requête DELETE : supprimer une personne
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
            $stmt->execute([$id]);
            http_response_code(200);
            echo json_encode(['message' => 'Person deleted']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required']);
        }
        break;

    default:
        http_response_code(405); // Méthode non autorisée
        echo json_encode(['error' => 'Method Not Allowed']);
        break;
}
?>