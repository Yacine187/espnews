<?php

namespace App\Models;

use Config\Database;
use PDO;

class Categorie
{
    private int $id;
    private string $libelle;

    public function __construct(int $id = 0, string $libelle = '')
    {
        $this->id = $id;
        $this->libelle = $libelle;
    }

    // ============ GETTERS ============

    public function getId(): int
    {
        return $this->id;
    }

    public function getLibelle(): string
    {
        return $this->libelle;
    }

    // ============ MÉTHODES STATIQUES ============

    /**
     * Récupère toutes les catégories
     *
     * @return array Tableau d'objets Categorie
     */
    public static function getAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT id, libelle FROM Categorie ORDER BY libelle ASC');
        
        $categories = [];
        while ($row = $stmt->fetch()) {
            $categories[] = new self($row['id'], $row['libelle']);
        }

        return $categories;
    }

    /**
     * Récupère une catégorie par ID
     *
     * @param int $id L'ID de la catégorie
     * @return self|null La catégorie ou null si non trouvée
     */
    public static function getById(int $id): ?self
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id, libelle FROM Categorie WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? new self($row['id'], $row['libelle']) : null;
    }

    /**
     * Retourne les données comme tableau associatif
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'libelle' => $this->libelle,
        ];
    }
}