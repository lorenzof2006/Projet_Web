<?php

session_start();
date_default_timezone_set('Europe/Paris');

require __DIR__ . '/config/config.php';
require __DIR__ . '/app/core/helpers.php';
require __DIR__ . '/app/core/Database.php';
require __DIR__ . '/app/core/Controller.php';

spl_autoload_register(function ($classe) {
    foreach (['models', 'controllers'] as $dossier) {
        $fichier = __DIR__ . "/app/$dossier/$classe.php";
        if (file_exists($fichier)) {
            require $fichier;
            return;
        }
    }
});

$routes = [
    'accueil'     => ['PostController', 'index'],
    'publier'     => ['PostController', 'create'],
    'supprimer'   => ['PostController', 'delete'],
    'voter'       => ['VoteController', 'toggle'],
    'inscription' => ['AuthController', 'signup'],
    'connexion'   => ['AuthController', 'login'],
    'deconnexion' => ['AuthController', 'logout'],
];

$page = $_GET['page'] ?? 'accueil';

if (!isset($routes[$page])) {
    http_response_code(404);
    exit('Page introuvable.');
}

[$nomControleur, $methode] = $routes[$page];
$controleur = new $nomControleur();
$controleur->$methode();
