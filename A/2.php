<?php

$velos = array(
    array("modele" => "VTT Rockrider", "prix_jour" => 8000),
    array("modele" => "Vélo électrique", "prix_jour" => 15000),
    array("modele" => "Velo 3", "prix_jour" => 6500),
    array("modele" => "Velo 4", "prix_jour" => 9500),
    array("modele" => "VTT Trek", "prix_jour" => 12000)
);

$plusCher = $velos[0];

foreach ($velos as $velo) {
    if ($velo["prix_jour"] > $plusCher["prix_jour"]) {
        $plusCher = $velo;
    }
}

echo $plusCher["modele"];
?>


//vallideeeeee