<?php

namespace App\Models;

use Config\Database;
use DateTime;

class Article
{
    private int $id;
    private string $titre;
    private string $contenu;
    private DateTime $dateCreation;
    private DateTime $dateModification;
    private int $categorieId;
    private ?string $categorieNom = null;

    public function __construct(
        int $id = 0,
        string $titre = '',
        string $contenu = '',
        DateTime $dateCreation = null,
        DateTime $dateModification = null,
        int $categorieId = 0,
        ?string $categorieNom = null
    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->dateCreation = $dateCreation ?? new DateTime();
        $this->dateModification = $dateModification ?? new DateTime();
        $this->categorieId = $categorieId;
        $this->categorieNom = $categorieNom;
    }

    // ============ GETTERS ============

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function getDateCreation(): DateTime
    {
        return $this->dateCreation;
    }

    public function getDateModification(): DateTime
    {
        return $this->dateModification;
    }

    public function getCategorieId(): int
    {
        return $this->categorieId;
    }

    public function getCategorieNom(): ?string
    {
        return $this->categorieNom;
    }

    // ============ MÉTHODES STATIQUES ============

    /**
     * Récupère tous les articles avec filtre optionnel par catégorie
     *
     * @param int $categorieId ID de la catégorie (0 = toutes)
     * @return array Tableau d'objets Article triés par date DESC
     */
    public static function getAll(int $categorieId = 0): array
    {
        $db = Database::getConnection();

        if ($categorieId > 0) {
            $stmt = $db->prepare('
                SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, a.categorie, c.libelle
                FROM Article a
                JOIN Categorie c ON a.categorie = c.id
                WHERE a.categorie = ?
                ORDER BY a.dateCreation DESC
            ');
            $stmt->execute([$categorieId]);
        } else {
            $stmt = $db->prepare('
                SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, a.categorie, c.libelle
                FROM Article a
                JOIN Categorie c ON a.categorie = c.id
                ORDER BY a.dateCreation DESC
            ');
            $stmt->execute();
        }

        $articles = [];
        while ($row = $stmt->fetch()) {
            $articles[] = self::hydrateFromRow($row);
        }

        return $articles;
    }

    /**
     * Récupère un article par ID avec ses données de catégorie
     *
     * @param int $id L'ID de l'article
     * @return self|null L'article ou null si non trouvé
     */
    public static function getById(int $id): ?self
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, a.categorie, c.libelle
            FROM Article a
            JOIN Categorie c ON a.categorie = c.id
            WHERE a.id = ?
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::hydrateFromRow($row) : null;
    }

    /**
     * Récupère les articles similaires (même catégorie, sauf celui-ci)
     *
     * @param int $articleId ID de l'article de référence
     * @param int $categorieId ID de la catégorie
     * @param int $limit Nombre d'articles à retourner
     * @return array Tableau d'objets Article
     */
    public static function getSimilaires(int $articleId, int $categorieId, int $limit = 3): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, a.categorie, c.libelle
            FROM Article a
            JOIN Categorie c ON a.categorie = c.id
            WHERE a.categorie = ? AND a.id != ?
            ORDER BY a.dateCreation DESC
            LIMIT ?
        ');
        $stmt->execute([$categorieId, $articleId, $limit]);

        $articles = [];
        while ($row = $stmt->fetch()) {
            $articles[] = self::hydrateFromRow($row);
        }

        return $articles;
    }

    // ============ MÉTHODES UTILITAIRES ============

    /**
     * Hydrate un objet Article à partir d'une ligne DB
     * @param array $row Ligne de la base de données
     */
    private static function hydrateFromRow(array $row): self
    {
        return new self(
            (int)$row['id'],
            $row['titre'],
            $row['contenu'],
            new DateTime($row['dateCreation']),
            new DateTime($row['dateModification']),
            (int)$row['categorie'],
            $row['libelle']
        );
    }

    /**
     * Retourne les données comme tableau associatif
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'contenu' => $this->contenu,
            'dateCreation' => $this->dateCreation->format('Y-m-d H:i:s'),
            'dateModification' => $this->dateModification->format('Y-m-d H:i:s'),
            'categorie' => $this->categorieId,
            'categorie_nom' => $this->categorieNom,
        ];
    }

    /**
     * Utilitaire : format du texte (timAgo)
     */
    public function getTimeAgo(): string
    {
        $now = new DateTime();
        $diff = $now->diff($this->dateCreation);

        if ($diff->days == 0) {
            if ($diff->h > 0) {
                return "Il y a {$diff->h} heure" . ($diff->h > 1 ? 's' : '');
            }
            return "Il y a {$diff->i} minute" . ($diff->i > 1 ? 's' : '');
        }

        if ($diff->days == 1) {
            return 'Hier';
        }

        if ($diff->days < 7) {
            return "Il y a {$diff->days} jour" . ($diff->days > 1 ? 's' : '');
        }

        return $this->dateCreation->format('d/m/Y');
    }

    /**
     * Génère un extrait du contenu (premier 160 caractères)
     */
    public function getExcerpt(int $length = 160): string
    {
        $excerpt = mb_substr(strip_tags($this->contenu), 0, $length);
        return $excerpt . (strlen($this->contenu) > $length ? '…' : '');
    }
}