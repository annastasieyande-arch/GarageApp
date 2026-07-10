<?php
/** @var ReparationController $controller */

echo "\n--- Chiffre d'affaires du garage ---\n";

$ca = $controller->calculerChiffreAffaires();

echo "Réparations terminées : {$ca['nombre_reparations']}\n";
echo "Montant total généré  : " . number_format($ca['total'], 0, ',', ' ') . " FCFA\n";
