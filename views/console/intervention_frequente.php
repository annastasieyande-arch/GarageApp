<?php
/** @var ReparationController $controller */

echo "\n--- Intervention la plus fréquente ---\n";

$resultat = $controller->getInterventionLaPlusFrequente();

if ($resultat === null) {
    echo "Aucune donnée disponible.\n";
} else {
    echo "Type le plus fréquent : {$resultat['type_intervention']}\n";
    echo "Nombre d'occurrences  : {$resultat['total']}\n";
}
