<?php

namespace App;

use App\Controllers\HomeController;
use App\Controllers\ArticleController;

class Router
{
    private string $currentRoute = '';
    private array $params = [];
    private string $controller = '';
    private string $method = '';

    public function __construct()
    {
        $this->parseUrl();
    }

    /**
     * Parse l'URL et détermine la route
     */
    private function parseUrl(): void
    {
        // Récupère l'URL depuis $_GET['url'] ou $_SERVER['REQUEST_URI']
        if (isset($_GET['url'])) {
            $url = trim($_GET['url'], '/');
        } else {
            $url = isset($_SERVER['REQUEST_URI']) 
                ? trim(str_replace('/espnews/public/', '', $_SERVER['REQUEST_URI']), '/')
                : '';
        }

        $this->currentRoute = $url ?: 'home';

        // Parse les paramètres GET
        $this->params = $_GET;
    }

    /**
     * Route la requête vers le contrôleur approprié
     */
    public function dispatch(): array
    {
        // Routes disponibles
        $routes = [
            'home' => [HomeController::class, 'index'],
            '' => [HomeController::class, 'index'],
            'article' => [ArticleController::class, 'show'],
        ];

        // Récupère la route
        $routeParts = explode('/', $this->currentRoute);
        $routeKey = $routeParts[0] ?? 'home';

        if (!isset($routes[$routeKey])) {
            $routeKey = 'home';
        }

        [$controllerName, $methodName] = $routes[$routeKey];

        // Instancie le contrôleur et appelle la méthode
        $controller = new $controllerName();
        return $controller->$methodName($this->params);
    }

    /**
     * Retourne la route actuelle
     */
    public function getCurrentRoute(): string
    {
        return $this->currentRoute;
    }

    /**
     * Retourne les paramètres
     */
    public function getParams(): array
    {
        return $this->params;
    }
}