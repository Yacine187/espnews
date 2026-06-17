<?php

// Configuration et autoload
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php'; // Optionnel si tu utilises Composer
// Sinon, autoload manuel:
spl_autoload_register(function ($class) {
    // Remplace les backslashes par des slashes
    $class = str_replace('\\', '/', $class);
    $file = BASE_PATH . '/' . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Router;

// Crée une instance du routeur et dispatch
$router = new Router();
$data = $router->dispatch();

// Vérifie s'il y a une erreur
if (isset($data['error']) && $data['error'] !== null) {
    // Redirige vers l'accueil si article non trouvé
    header('Location: index.php');
    exit;
}

// Détermine la vue à afficher
$route = $router->getCurrentRoute();
$routeParts = explode('/', $route);
$routeKey = $routeParts[0] ?? 'home';

if ($routeKey === 'article') {
    $viewFile = BASE_PATH . '/app/views/article/show.php';
} else {
    $viewFile = BASE_PATH . '/app/views/home/index.php';
}

// Inclut la vue avec les données
if (file_exists($viewFile)) {
    include $viewFile;
} else {
    die('Vue non trouvée: ' . $viewFile);
}