<?php

// formAdd.php : formulaire d'insertion (exo 13 et exo 16)
// la page affiche seulement le formulaire (voir slide 90)

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <!-- style de l'exo 16 (exo 13 demande ni css ni js : enlever cette ligne si besoin) -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card form-card">
        <h2>Ajouter une personne</h2>
        <!-- form : action="addPerson.php" method="POST" (voir slide 90) -->
        <form action="addPerson.php" method="POST">
            <p>
                <label for="form_nom">Nom:</label>
                <input type="text" name="valNom" id="form_nom" maxlength="20" required>
            </p>
            <p>
                <label for="form_prenom">Prénom:</label>
                <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
            </p>
            <p>
                <label for="form_points">Points:</label>
                <input type="number" step="any" name="valPoints" id="form_points" required>
            </p>
            <p>
                <input type="submit" value="Insérer" class="btn btn-add">
                <!-- exo 16 : annuler = retour vers index.html -->
                <a href="index.html" class="btn btn-cancel">Annuler</a>
            </p>
        </form>
    </div>
</body>
</html>
