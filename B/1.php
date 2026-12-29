<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un vélo</title>
</head>
<body>
    <form method="post" action="">
        <label>
            Modèle :
            <input type="text" name="modele">
        </label><br>

        <label>
            Référence :
            <input type="text" name="reference">
        </label><br>

        <label>
            Prix / jour :
            <input type="text" name="prix_jour">
        </label><br>

        <button type="submit">Envoyer</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $modele = $_POST['modele'] ?? '';
        $reference = $_POST['reference'] ?? '';
        $prixJour = $_POST['prix_jour'] ?? '';

        echo "<p>Modèle : $modele</p>";
        echo "<p>Référence : $reference</p>";
        echo "<p>Prix / jour : $prixJour</p>";
    }
    ?>
</body>
</html>