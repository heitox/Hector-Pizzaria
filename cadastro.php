<?php 
include 'data.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php print $nomeLoja; ?></title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>

    <?php require 'partials/header.php'; ?>

<div class="container">

    <div class="left">
        <h1>Seja Bem-vindo 🍕</h1>
        <p>Cadastre-se para pedir a melhor pizza da cidade</p>
    </div>

    <div class="right">
        <form class="login-box">
            <h2>Login</h2>

            <input type="email" placeholder="Email" required>
            <input type="tel" placeholder="CPF" required>
            <input type="password" placeholder="Senha" required>
            <input type="password" placeholder="Confirme a Senha" required>

            <button type="submit">Entrar</button>

            <p>Já tem uma conta? <a href="login.php">Entrar</a></p>
        </form>
    </div>

</div>

</body>
</html>