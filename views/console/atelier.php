<?php
/** @var ReparationController $controller */

echo "\n--- Véhicules en attente de réparation ---\n";

$vehicules = $controller->getVehiculesEnAttente();

if (empty($vehicules)) {
    echo "Aucun véhicule en attente de réparation.\n";
} else {
    foreach ($vehicules as $v) {
        echo "----------------------------------------\n";
        echo "ID           : {$v['id']}\n";
        echo "Plaque       : {$v['plaque_immatriculation']}\n";
        echo "Client       : {$v['nom_client']}\n";
        echo "Heures       : {$v['heures_travail']} h\n";
        echo "Intervention : {$v['type_intervention']}\n";
    }
    echo "----------------------------------------\n";
}
