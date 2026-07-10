<?php
/** @var ReparationController $controller */

echo "\n--- Clôturer une réparation ---\n";

echo "ID de la réparation à clôturer : ";
$id = (int) trim(readline());

$resultat = $controller->cloturerReparation($id);

echo "\n" . ($resultat['success'] ? "[OK] " : "[ERREUR] ") . $resultat['message'] . "\n";
