<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Categorie;

class ArticleController
{
    /**
     * Affiche la page détail d'un article
     *
     * @param array $params Paramètres URL (id)
     * @return array Données à passer à la vue
     */
    public function show(array $params = []): array
    {
        $id = isset($params['id']) ? (int)$params['id'] : 0;

        if ($id <= 0) {
            return ['error' => 'Article non trouvé', 'article' => null];
        }

        // Récupère l'article
        $article = Article::getById($id);

        if (!$article) {
            return ['error' => 'Article non trouvé', 'article' => null];
        }

        // Récupère les articles similaires (même catégorie)
        $similaires = Article::getSimilaires(
            $article->getId(),
            $article->getCategorieId(),
            3
        );

        // Récupère toutes les catégories pour la navigation
        $categories = Categorie::getAll();

        return [
            'error' => null,
            'article' => $article,
            'similaires' => $similaires,
            'categories' => $categories,
            'pageTitle' => htmlspecialchars($article->getTitre()),
        ];
    }
}