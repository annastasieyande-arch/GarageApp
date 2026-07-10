<?php
require_once __DIR__ . '/controllers/ReparationController.php';

$controller = new ReparationController();

function afficherMenu(): void
{
    echo "\n===================================\n";
    echo "   GESTION GARAGE - MENU ATELIER\n";
    echo "===================================\n";
    echo "1. Enregistrer un nouveau véhicule\n";
    echo "2. Afficher les véhicules en attente\n";
    echo "3. Clôturer une réparation\n";
    echo "4. Afficher le chiffre d'affaires\n";
    echo "5. Afficher l'intervention la plus fréquente\n";
    echo "0. Quitter\n";
    echo "===================================\n";
    echo "Votre choix : ";
}

$continuer = true;

while ($continuer) {
    afficherMenu();
    $choix = trim(readline());

    switch ($choix) {
        case '1':
            require __DIR__ . '/views/console/enregistrer.php';
            break;

        case '2':
            require __DIR__ . '/views/console/atelier.php';
            break;

        case '3':
            require __DIR__ . '/views/console/cloturer.php';
            break;

        case '4':
            require __DIR__ . '/views/console/chiffre_affaires.php';
            break;

        case '5':
            require __DIR__ . '/views/console/intervention_frequente.php';
            break;

        case '0':
            echo "\nAu revoir !\n";
            $continuer = false;
            break;

        default:
            echo "\nChoix invalide, veuillez réessayer.\n";
    }
}
