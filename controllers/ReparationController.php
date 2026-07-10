<?php
require_once __DIR__ . '/../models/ReparationModel.php';


class ReparationController
{
    private ReparationModel $model;

    
    private const TARIFS = [
        'DIAGNOSTIC'  => 10000,
        'MECANIQUE'   => 25000,
        'CARROSSERIE' => 35000,
    ];

    public const TYPES_INTERVENTION = ['DIAGNOSTIC', 'MECANIQUE', 'CARROSSERIE'];

    public function __construct()
    {
        $this->model = new ReparationModel();
    }

    
    public function enregistrerVehicule(array $donnees): array
    {
        $plaque = trim((string)($donnees['plaque'] ?? ''));
        $client = trim((string)($donnees['client'] ?? ''));
        $heures = (int)($donnees['heures'] ?? 0);
        $type   = strtoupper(trim((string)($donnees['type'] ?? '')));

        if ($plaque === '' || $client === '') {
            return ['success' => false, 'message' => "La plaque d'immatriculation et le nom du client sont obligatoires."];
        }

        if (!in_array($type, self::TYPES_INTERVENTION, true)) {
            return ['success' => false, 'message' => "Le type d'intervention doit être DIAGNOSTIC, MECANIQUE ou CARROSSERIE."];
        }

        
        if ($heures <= 0) {
            return ['success' => false, 'message' => "Le nombre d'heures de travail doit être strictement supérieur à 0."];
        }

        $ok = $this->model->insert([
            'plaque' => $plaque,
            'client' => $client,
            'heures' => $heures,
            'type'   => $type,
        ]);

        return $ok
            ? ['success' => true, 'message' => "Véhicule enregistré avec succès (statut : EN_ATTENTE)."]
            : ['success' => false, 'message' => "Une erreur est survenue lors de l'enregistrement."];
    }

    
    public function getVehiculesEnAttente(): array
    {
        return $this->model->selectByStatut('EN_ATTENTE');
    }

    
    public function cloturerReparation(int $id): array
    {
        if ($id <= 0) {
            return ['success' => false, 'message' => "Identifiant invalide."];
        }

        $reparation = $this->model->selectById($id);

        
        if (!$reparation) {
            return ['success' => false, 'message' => "Aucune réparation trouvée avec l'ID $id."];
        }

        if ($reparation['statut'] === 'TERMINEE') {
            return ['success' => false, 'message' => "La réparation #$id est déjà terminée."];
        }

        $ok = $this->model->updateStatut($id, 'TERMINEE');

        return $ok
            ? ['success' => true, 'message' => "Réparation #$id clôturée avec succès."]
            : ['success' => false, 'message' => "Erreur lors de la clôture de la réparation #$id."];
    }

    
    public function calculerChiffreAffaires(): array
    {
        $reparationsTerminees = $this->model->selectByStatut('TERMINEE');

        $total = 0;
        foreach ($reparationsTerminees as $reparation) {
            $taux = self::TARIFS[$reparation['type_intervention']] ?? 0;
            $total += $taux * (int)$reparation['heures_travail'];
        }

        return [
            'total'               => $total,
            'nombre_reparations'  => count($reparationsTerminees),
            'details'             => $reparationsTerminees,
        ];
    }

    
    public function getInterventionLaPlusFrequente(): ?array
    {
        return $this->model->selectTypeInterventionLePlusFrequent();
    }
}
