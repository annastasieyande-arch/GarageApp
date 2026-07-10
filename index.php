<?php
require_once __DIR__ . '/controllers/ReparationController.php';

$controller = new ReparationController();
$action = $_GET['action'] ?? 'accueil';

switch ($action) {

    
    case 'enregistrer':
        $message = null;
        $success = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultat = $controller->enregistrerVehicule($_POST);
            $message  = $resultat['message'];
            $success  = $resultat['success'];
        }
        require __DIR__ . '/views/web/accueil.php';
        break;

    
    case 'atelier':
        $vehicules = $controller->getVehiculesEnAttente();
        require __DIR__ . '/views/web/atelier.php';
        break;

    
    case 'cloturer':
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        $resultat  = $controller->cloturerReparation($id);
        $message   = $resultat['message'];
        $success   = $resultat['success'];
        $vehicules = $controller->getVehiculesEnAttente();
        require __DIR__ . '/views/web/atelier.php';
        break;

    
    case 'tableau_bord':
        $ca = $controller->calculerChiffreAffaires();
        $interventionFrequente = $controller->getInterventionLaPlusFrequente();
        require __DIR__ . '/views/web/tableau_bord.php';
        break;

    case 'accueil':
    default:
        $message = null;
        $success = false;
        require __DIR__ . '/views/web/accueil.php';
        break;
}
