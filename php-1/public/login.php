<?php

defined('CONTROLE') or die('Acesso negado');
// verifica se o formulário foi enviado
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $usuario = $_POST['usuario'] ?? null;
    $senha = $_POST['senha'] ?? null;
    $erro = null;

    if(empty($usuario) || empty($senha)){
        $erro = 'Usuário e senha são obrigatórios';
    }

    if(empty($erro)){
        $usuarios = require __DIR__ . '/../inc/usuarios.php';

        foreach($usuarios as $user){
            if($user['usuario'] == $usuario && password_verify($senha, $user['password'])){
                $_SESSION['usuario'] = $usuario;
                header('Location: index.php?rota=home');
                exit;
            }
        }

        $erro = 'Usuário ou senha inválidos';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form action="index.php?rota=login" method="post">
        <input type="text" name="usuario" id="usuario" placeholder="Usuário">
        <input type="password" name="senha" id="senha" placeholder="Senha">
        <button type="submit">Login</button>
    </form>
    <?php if(!empty($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>


</body>
</html>