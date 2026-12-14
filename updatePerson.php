<?php

// updatePerson.php : traite le formulaire formUpdate.php (exo 14 et exo 16)
// modifie une ligne de la table person de db_persons


// on accepte seulement les requêtes post (voir slide 97)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
    exit;
}

// récupérer les valeurs du formulaire (voir slides 98-99)
// les noms valId, valNom, valPrenom, valPoints viennent de l'énoncé (exo 14)
$id     = $_POST["valId"] ?? "";
$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// vérifier les données : id entier, champs non vides, 20 caractères max, points numériques
if (!ctype_digit((string) $id) || $nom === "" || $prenom === "" || mb_strlen($nom) > 20 || mb_strlen($prenom) > 20 || !is_numeric($points)) {
    echo "Données invalides. <a href='formUpdate.php'>Retour au formulaire</a>";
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

    // vérifier que l'id existe (sinon rien à modifier)
    $check = $pdo->prepare("SELECT COUNT(*) FROM person WHERE id = :id");
    $check->execute(["id" => $id]);
    if ($check->fetchColumn() == 0) {
        echo "Aucune personne avec l'id " . htmlspecialchars($id) . ". <a href='formUpdate.php'>Retour au formulaire</a>";
        exit;
    }

    // construire la requête paramétrée update (voir slides 98-99)
    $sql  = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // exécuter la requête (voir slide 99)
    $stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points, "id" => $id]);

    // redirection après la mise à jour (voir slide 93)
    // exo 14 : vers persons.php ; exo 16 : vers index.html
    header("Location: index.html");
    exit;
} catch (PDOException $e) {
    echo "erreur mysql : " . htmlspecialchars($e->getMessage());
    exit;
}
