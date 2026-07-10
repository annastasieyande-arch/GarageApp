<?php
/** @var ReparationController $controller */

echo "\n--- Enregistrement d'un nouveau véhicule ---\n";

echo "Plaque d'immatriculation : ";
$plaque = trim(readline());

echo "Nom du client : ";
$client = trim(readline());

echo "Heures de travail estimées : ";
$heures = trim(readline());

echo "Type d'intervention (DIAGNOSTIC / MECANIQUE / CARROSSERIE) : ";
$type = strtoupper(trim(readline()));

$resultat = $controller->enregistrerVehicule([
    'plaque' => $plaque,
    'client' => $client,
    'heures' => $heures,
    'type'   => $type,
]);

echo "\n" . ($resultat['success'] ? "[OK] " : "[ERREUR] ") . $resultat['message'] . "\n";
