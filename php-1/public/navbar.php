<?php

defined('CONTROLE') or die('Acesso negado');
?>

<hr>
    <span>Bem-vindo, <?php echo $USUARIO_LOGADO; ?></span>
    <a href="?rota=logout">Sair</a>
</hr>

<nav>
    <a href="?rota=home">Home</a>
    <a href="?rota=page1">Página 1</a>
    <a href="?rota=page2">Página 2</a>
    <a href="?rota=page3">Página 3</a>
</nav>
<hr>