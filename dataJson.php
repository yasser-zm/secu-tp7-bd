<?php

// dataJson.php : exo 16 - renvoie le contenu de la table person en json
// utilisé par index.html (tableau) et par le bouton console tableau


// dire au navigateur que la réponse est du json
header("Content-Type: application/json; charset=utf-8");

try {
    // paramètres de connexion au sgbd (voir slide 81)
    $host     = "localhost";
    $user     = "root";
    $password = "";            // mdp vide (voir slide 81)
    $dbname   = "db_persons";
    $port     = 3306;

    // dsn (voir slide 82) ; utf8mb4 pour les accents
    $dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

    // création d'un objet pdo = connexion au sgbd (voir slide 82)
    $pdo = new PDO($dsn, $user, $password);
    // les erreurs sql deviennent des exceptions (aide au debug)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // construire et exécuter la requête (voir slides 83-84)
    $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

    // mettre toutes les lignes dans un tableau associatif (voir slide 84)
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // convertir le tableau php en json et l'afficher
    echo json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // en cas d'erreur : code http 500 + message json
    http_response_code(500);
    echo json_encode(["erreur" => $e->getMessage()]);
}
