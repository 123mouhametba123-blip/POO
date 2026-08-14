<?php

require_once dirname(__DIR__) ."/controller/controllerV1.php";

$routes = [
    '/' => [
        'controller' => 'noteController.php',
        'action' => 'note'
    ],
       '/login' => [
        'controller' => 'noteController.php',
        'action' => 'acceuol'
    ]
      
];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (isset($routes[$uri])) {

    $action = $routes[$uri]['action'];

    $action();

} else {
    echo 'page introuvable';
}