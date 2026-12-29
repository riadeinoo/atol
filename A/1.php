<?php

$velos = array(
    array("modele" => "VTT Rockrider", "prix_jour" => 8000),
    array("modele" => "Velo 2", "prix_jour" => 5000),
    array("modele" => "Velo 3", "prix_jour" => 6500),
    array("modele" => "Velo 4", "prix_jour" => 9500),
    array("modele" => "VTT Trek", "prix_jour" => 12000)
);

foreach ($velos as $velo) {
    echo $velo["modele"] . " : " . $velo["prix_jour"] . "<br>";
}
?>

 //validee