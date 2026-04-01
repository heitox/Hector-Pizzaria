<?php 
include 'data.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php print $nomeLoja; ?></title>
    <link rel="stylesheet" href="cardapio.css">
</head>
<body>
        
    <?php require 'partials/header.php'; ?>

<section class="menu">

    <h1 class="title">NOSSO <span>MENU</span></h1>

    <div class="box-container">

        <!-- ITEM -->
        <div class="box">
            <img src="IMG/pizza1.png" alt="">
            <h3>Pizza | Pepperoni</h3>
            <div class="price">R$ 49,99 <span>R$54,99</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

        <div class="box">
            <img src="IMG/pizza2.png" alt="">
            <h3>Pizza | Marguerita</h3>
            <div class="price">R$ 35,99 <span>R$41,99</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

        <div class="box">
            <img src="IMG/pizza3.png" alt="">
            <h3>Pizza | Calabresa Especial</h3>
            <div class="price">R$ 39,90 <span>R$46,90</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

        <div class="box">
            <img src="IMG/pizza4.png" alt="">
            <h3>Pizza | Portuguesa Completa</h3>
            <div class="price">R$ 42,90 <span>R$49,99</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

        <div class="box destaque">
            <img src="IMG/pizza5.jpg" alt="">
            <h3>Pizza | Calabresa com Queijo</h3>
            <div class="price">R$ 44,90 <span>R$52,90</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

        <div class="box">
            <img src="IMG/pizza6.jpg" alt="">
            <h3>Pizza | 4 Queijos Cremosa</h3>
            <div class="price">R$ 41,90 <span>R$50,90</span></div>
            <a href="#" class="btn">Adicionar ao Carrinho</a>
        </div>

    </div>

</section>

</body>
</html>