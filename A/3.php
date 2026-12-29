<?php
$pdo = new PDO('mysql:host=localhost;dbname=velo_nador;charset=utf8mb4', 'root', '');

$velos = $pdo->query('SELECT * FROM velos')->fetchAll(PDO::FETCH_ASSOC);

function filtrerParPrixMax($velos, $max) {
    $resultat = [];

    foreach ($velos as $velo) {
        if ($velo['prix_jour'] <= $max) {
            $resultat[] = $velo;
        }
    }

    return $resultat;
}

$filtres = filtrerParPrixMax($velos, 8000);

foreach ($filtres as $velo) {
    echo $velo['modele'] . ' - ' . $velo['prix_jour'] . "<br>";
}


//valideeeru