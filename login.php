<?php
require_once 'init.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {

$ids = array_column($login, 'id');
$novoId = $ids ? max($ids) +1: 1;

$login[] = [
    'id'=> $novoId,
    'email'=> $_POST['email'],
    'senha'=> $_POST['senha'],
];

}
print_r($login);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php print $nomeLoja; ?></title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    
    <?php require 'partials/headerlogin.php'; ?>

<div class="container">

    <div class="left">
        <h1>Bem-vindo de volta 🍕</h1>
        <p>Entre para pedir a melhor pizza da cidade</p>
    </div>

    <div class="right">
        <form class="login-box" method="POST">
            <h2>Login</h2>

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>

            <button type="submit">Entrar</button>

            <p>Não tem conta? <a href="cadastro.php">Cadastrar</a></p>
        </form>
    </div>

</div>

</body>
</html>