<?php
session_start();
require_once 'data.php';

$mensagem = "";

if (!isset($_SESSION['produtos']) || !is_array($_SESSION['produtos'])) {
    $_SESSION['produtos'] = $produtos_bases;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = htmlspecialchars($_POST["nome"] ?? "");
    $categoria = htmlspecialchars($_POST["categoria"] ?? "");
    $preco = $_POST["preco"] ?? "";
    $imagem = htmlspecialchars($_POST["imagem"] ?? "");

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

        $mensagem = "Produto cadastrado com sucesso ✅";

    } else {
        $mensagem = "Preencha todos os campos ❌";
    }
}
?>