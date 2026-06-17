<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Categorie;

class HomeController
{
    /**
     * Affiche la page d'accueil (liste des articles avec filtrage optionnel)
     *
     * @param array $params Paramètres GET (categorie)
     * @return array Données à passer à la vue
     */
    public function index(array $params = []): array
    {
        $categorieId = isset($params['categorie']) ? (int)$params['categorie'] : 0;

        // Récupère tous les articles ou filtrés par catégorie
        $articles = Article::getAll($categorieId);
        
        // Récupère toutes les catégories pour la navigation
        $categories = Categorie::getAll();

        // Récupère le nom de la catégorie active si filtrée
        $categorieName = '';
        if ($categorieId > 0) {
            $categorie = Categorie::getById($categorieId);
            $categorieName = $categorie ? $categorie->getLibelle() : '';
        }

        return [
            'articles' => $articles,
            'categories' => $categories,
            'categorieId' => $categorieId,
            'categorieName' => $categorieName,
            'pageTitle' => $categorieName ? htmlspecialchars($categorieName) : 'À la une',
        ];
    }
}