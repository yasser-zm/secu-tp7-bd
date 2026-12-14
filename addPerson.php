<?php

// addPerson.php : traite le formulaire formAdd.php (exo 13 et exo 16)
// insère une ligne dans la table person de db_persons


// on accepte seulement les requêtes post (voir slide 90)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// récupérer les valeurs du formulaire (voir slide 92)
// les noms valNom, valPrenom, valPoints viennent de l'énoncé (exo 13)
$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// vérifier les données : champs non vides, 20 caractères max, points numériques
if ($nom === "" || $prenom === "" || mb_strlen($nom) > 20 || mb_strlen($prenom) > 20 || !is_numeric($points)) {
    echo "Données invalides. <a href='formAdd.php'>Retour au formulaire</a>";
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

    // prochain id : la table n'a pas d'auto_increment (exo 6), donc max(id) + 1 (voir slide 83)
    $id = (int) $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

    // construire la requête paramétrée (voir slide 92)
    $sql  = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
    $stmt = $pdo->prepare($sql);

    // exécuter la requête (voir slide 92)
    $stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

    // redirection après l'insertion (voir slide 93)
    // exo 13 : vers persons.php ; exo 16 : vers index.html
    header("Location: index.html");
    exit;
} catch (PDOException $e) {
    echo "erreur mysql : " . htmlspecialchars($e->getMessage());
    exit;
}
