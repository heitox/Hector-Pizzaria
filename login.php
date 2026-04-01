

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php print $nomeLoja; ?></title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    
    <?php require 'partials/header.php'; ?>

<div class="container">

    <div class="left">
        <h1>Bem-vindo de volta 🍕</h1>
        <p>Entre para pedir a melhor pizza da cidade</p>
    </div>

    <div class="right">
        <form class="login-box">
            <h2>Login</h2>

            <input type="email" placeholder="Email" required>
            <input type="password" placeholder="Senha" required>

            <button type="submit">Entrar</button>

            <p>Não tem conta? <a href="cadastro.php">Cadastrar</a></p>
        </form>
    </div>

</div>

</body>
</html>