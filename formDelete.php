<?php

// formDelete.php : formulaire de suppression (exo 15 et exo 16)
// la page affiche seulement le formulaire (voir slide 102)

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <!-- style de l'exo 16 (exo 15 demande ni css ni js : enlever cette ligne si besoin) -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card form-card">
        <h2>Supprimer une personne</h2>
        <!-- form : action="deletePerson.php" method="POST" (voir slide 102) -->
        <form action="deletePerson.php" method="POST">
            <p>
                <label for="form_id">id:</label>
                <input type="number" name="valId" id="form_id" required>
            </p>
            <p>
                <input type="submit" value="Supprimer" class="btn btn-delete">
                <!-- exo 16 : annuler = retour vers index.html -->
                <a href="index.html" class="btn btn-cancel">Annuler</a>
            </p>
        </form>
    </div>
</body>
</html>
