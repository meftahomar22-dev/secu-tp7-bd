<?php
// Récupérer l'URL de la requête
$request = $_SERVER['REQUEST_URI'];

// Gérer la route pour /api/persons
if (preg_match('/^\/monProjet\/api\/persons\/(\d+)$/', $request, $matches)) {
    // L'ID est dans $matches[1], passer l'ID à persons.php
    $id = $matches[1];
    include 'persons.php'; // Inclure le fichier persons.php
} else if ($request == '/monProjet/api/persons') {
    // Pour la route sans ID (récupérer toutes les personnes)
    include 'persons.php'; // Inclure le fichier persons.php
} else {
    // Route non trouvée
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
}
?>