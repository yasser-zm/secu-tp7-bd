<?php

// deletePerson.php : traite le formulaire formDelete.php (exo 15 et exo 16)
// supprime une ligne de la table person de db_persons


// on accepte seulement les requêtes post (voir slide 102)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

// récupérer la valeur du formulaire (voir slide 103)
// le nom valId vient de l'énoncé (exo 15)
$id = $_POST["valId"] ?? "";

// vérifier que l'id est un entier
if (!ctype_digit((string) $id)) {
    echo "Id invalide. <a href='formDelete.php'>Retour au formulaire</a>";
    exit;
}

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

    // construire la requête paramétrée delete (même principe que l'insertion, voir slide 92)
    $sql  = "DELETE FROM person WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // exécuter la requête (voir slide 92)
    $stmt->execute(["id" => $id]);

    // si aucune ligne supprimée, l'id n'existait pas
    if ($stmt->rowCount() == 0) {
        echo "Aucune personne avec l'id " . htmlspecialchars($id) . ". <a href='formDelete.php'>Retour au formulaire</a>";
        exit;
    }

    // redirection après la suppression (voir slide 93)
    // exo 15 : vers persons.php ; exo 16 : vers index.html
    header("Location: index.html");
    exit;
} catch (PDOException $e) {
    echo "erreur mysql : " . htmlspecialchars($e->getMessage());
    exit;
}
