<?php
$pdo = new PDO('mysql:host=localhost;dbname=velo_nador;charset=utf8mb4', 'root', '');

$velos = $pdo->query('SELECT modele, prix_jour FROM velos')->fetchAll(PDO::FETCH_ASSOC);

function formatPrix($centimes) {
    return number_format($centimes / 100, 2, ',', ' ') . ' MAD';
}

foreach ($velos as $velo) {
    echo $velo['modele'] . ' : ' . formatPrix($velo['prix_jour']) . "<br>\n";
}


//valideruu