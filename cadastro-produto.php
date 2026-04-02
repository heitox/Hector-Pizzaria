<?php
require_once 'init.php';
if (isset($_GET['categoria'])) {
    print "Categoria selecionada: " . $_GET['categoria'];
}

$mensagem = "";

// cria a sessão se não existir

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = ($_POST["nome"] ?? "");
    $categoria = ($_POST["categoria"] ?? "");
    $preco = $_POST["preco"] ?? "";
    $imagem = ($_POST["imagem"] ?? "");

    if ($nome && $categoria && $preco) {

        $novoProduto = [
            'id' => time(),
            'nome' => $nome,
            'categoria' => $categoria,
            'preco' => $preco,
            'descricao_curta' => '',
            'descricao' => '',
            'imagem' => $imagem
        ];

        $_SESSION['produtos'][] = $novoProduto;

        $mensagem = "Produto cadastrado com sucesso ";

    } else {
        $mensagem = "Preencha todos os campos ";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cadastro-produto.css">
    <title>Cadastro de Produto</title>
</head>
<body>

<div class="box">
    <h2>Cadastro de Produto 🍕</h2>

    <?php if ($mensagem): ?>
        <p class="msg"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do produto" required>
        <input type="text" name="categoria" placeholder="Categoria" required>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required>
        <input type="text" name="imagem" placeholder="URL da imagem">

        <button type="submit">Cadastrar</button>
    </form>
</div>

<div class="filtros">
    <a href="?categoria=">Todos</a>
    <a href="?categoria=tradicional">Tradicional</a>
    <a href="?categoria=especial">Especial</a>
    <a href="?categoria=suprema">Suprema</a>

    <?php
        $categoria_get = $_GET['categoria'] ?? '';
    ?>
</div>

<div class="lista">
    <h2>📦 Produtos cadastrados</h2>

    <?php foreach($_SESSION['produtos'] as $produto): ?>

    <?php if ($categoria_get == '' || trim($produto['categoria']) == $categoria_get): ?>

        <div class="produto">
            <h3><?= $produto['nome'] ?></h3>
            <p>Categoria: <?= $produto['categoria'] ?></p>
            <p>Preço: R$ <?= $produto['preco'] ?></p>
        </div>

    <?php endif; ?>

<?php endforeach; ?>
</div>


</body>
</html>