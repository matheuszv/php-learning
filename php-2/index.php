<?php

// Definir constante de controle
define('CONTROLE', true);

// Incluir a classe ApiConsumer
require_once 'inc/api_consumer.php';

// Obter a rota da URL
$route = $_GET['route'] ?? 'home';

// Lista de rotas válidas
$routes = require 'inc/routes.php';

// Verificar se a rota existe
if (!in_array($route, $routes)) {
    $route = '404';
}

// Incluir o cabeçalho
require_once 'inc/header.php';

// Incluir o script da rota
require_once "scripts/$route.php";

?></content>