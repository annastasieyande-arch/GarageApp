<?php
require_once __DIR__ . '/Database.php';


class ReparationModel
{
    private PDO $pdo;
    private string $table = "reparations";

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    
    public function insert(array $data): bool
    {
        $sql = "INSERT INTO {$this->table}
                    (plaque_immatriculation, nom_client, heures_travail, type_intervention, statut)
                VALUES
                    (:plaque, :client, :heures, :type, 'EN_ATTENTE')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':plaque' => $data['plaque'],
            ':client' => $data['client'],
            ':heures' => $data['heures'],
            ':type'   => $data['type'],
        ]);
    }

    
    public function selectAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function selectById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function selectByStatut(string $statut): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE statut = :statut ORDER BY id ASC");
        $stmt->execute([':statut' => $statut]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function updateStatut(int $id, string $statut): bool
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET statut = :statut WHERE id = :id");
        return $stmt->execute([
            ':statut' => $statut,
            ':id'     => $id,
        ]);
    }

    
    public function selectTypeInterventionLePlusFrequent(): ?array
    {
        $sql = "SELECT type_intervention, COUNT(*) AS total
                FROM {$this->table}
                GROUP BY type_intervention
                ORDER BY total DESC
                LIMIT 1";
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}
