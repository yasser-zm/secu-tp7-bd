<?php

// persons.php : exo 12 - affiche le contenu de la table person
// (page web dynamique : voir slides 73-74)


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
} catch (PDOException $e) {
    echo "erreur mysql : " . htmlspecialchars($e->getMessage());
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <!-- afficher tous les champs dans un tableau html (voir slide 85) -->
    <table border="1">
<?php
// récupérer les résultats ligne par ligne en tableau associatif (voir slide 84)
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // htmlspecialchars évite l'injection de html dans la page
    echo "        <tr>";
    echo "<td>" . htmlspecialchars($row["id"])     . "</td>";
    echo "<td>" . htmlspecialchars($row["nom"])    . "</td>";
    echo "<td>" . htmlspecialchars($row["prenom"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["points"]) . "</td>";
    echo "</tr>\n";
}
?>
    </table>
</body>
</html>
