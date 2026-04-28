<?php

//iniciar a sessão

session_start();

//definir uma constante de controle

define('CONTROLE', true);

//verifica se há usuário logado

$USUARIO_LOGADO = $_SESSION['usuario'] ?? null;

//verifica qual a rota na url

if(empty($USUARIO_LOGADO)){
    $ROTA = 'login';
} else {
    $ROTA = $_GET['rota'] ?? 'home';
}


//analisa a rota

$rotas = [
    'login' => 'login.php',
    'home' => 'home.php',
    '404' => '404.php',
    'logout' => 'logout.php',
    'page1' => 'page1.php',
    'page2' => 'page2.php',
    'page3' => 'page3.php',
];

if(!empty($USUARIO_LOGADO)){
    if($ROTA=='login'){
        $ROTA = 'home';
    }
}

//verifica se a rota existe
if(!array_key_exists($ROTA, $rotas)){
    $ROTA = '404';
}

//inclui o arquivo da rota
include $rotas[$ROTA];