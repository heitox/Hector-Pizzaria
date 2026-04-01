<?php
include 'data.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <title><?php print $nomeLoja; ?></title>
</head>

<body>
    <?php require 'partials/header.php'; ?>

    <div class="home-container">
        <section id="home">
            <div class="content">
                <h3>HECTOR PIZZARIA. A MELHOR PIZZA DA CIDADE</h3>
                <P>Massas leves, ingredientes frescos. Cada mordida você quer mais</P>
                <a href="cardapio.php" class="btn">Peça Já</a>
            </div>
        </section>

    </div>

    <section class="about" id="about">
        <h2 class="title"> Sobre <span>Nós</span></h2>
        <div class="row">
            <div class="container-image">
                <img src="img/sobre2.png" alt="sobre-nos">
            </div>
            <div class="content">
                <h3>Nossa historia</h3>
                <p>Tudo começou na Itália, onde meu pai aprendeu a arte de fazer pizzas artesanais com receitas
                    tradicionais passadas de geração em geração. Com muito esforço e paixão, ele aperfeiçoou cada
                    detalhe, desde a massa até o molho especial.</p>

                <p>Com o tempo, esse amor pela pizza foi passado para seu filho, Hector, que cresceu aprendendo os
                    segredos da cozinha e desenvolvendo ainda mais essa tradição. Hoje, a Hector Pizzaria carrega esse
                    legado, trazendo o verdadeiro sabor italiano em cada pedaço.</p>
                <a href="#" class="btn">Saiba Mais</a>
            </div>
        </div>
    </section>

    <section class="menu" id="menu">
        <h2 class="title">Nosso <span>Menu</span></h2>

        <div class="box-container">
            <div class="box">
                <img src="img/pizza1.png" alt="item-1">
                <h3>Pizza | Pepperoni</h3>
                <div class="price">R$ 49,99  <span>R$54,99</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>
            <div class="box">
                <img src="img/pizza2.png" alt="item-2">
                <h3>Pizza | Marguerita</h3>
                <div class="price">R$ 35,99<span>R$41,90</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>
            <div class="box">
                <img src="img/pizza3.png" alt="item-3">
                <h3>Pizza | Calabresa Especial</h3>
                <div class="price">R$ 39,90<span>R$46,90</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>
            <div class="box">
                <img src="img/pizza4.png" alt="item-4">
                <h3>Pizza | Portuguesa Completa</h3>
                <div class="price">R$ 42,90 <span>R$49,99</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>
            <div class="box">
                <img src="img/pizza5.jpg" alt="item-5">
                <h3>Pizza | Calabresa Com Queijo</h3>
                <div class="price">R$ 44,90 <span>R$52,90</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>
            <div class="box">
                <img src="img/pizza6.jpg"   alt="item-6">
                <h3>Pizza | 4 Queijos Cremosa</h3>
                <div class="price">R$ 41,90<span>R$50,90</span></div>
                <a href="#" class="btn">Adicione ao Carrinho</a>
            </div>

        </div>
    </section>
    <footer class="footer" id="avalie">
        <div class="footer-container">
            <h2>Avalie nosso site</h2>

            <p>Nos conte como foi sua experiencia com a gente</p>

            <form class="form-avaliacao" action="processa-contato.php" method="get">

                <input type="text" placeholder="Seu nome" name="nome" required>

                <input type="email" placeholder="Seu email" name="email" required>

                <select required name="avaliacao" >
                    <option value="">Nota do site</option>
                    <option>⭐1 - Muito ruim</option>
                    <option>⭐⭐2 - Ruim</option>
                    <option>⭐⭐⭐3 - Médio</option>
                    <option>⭐⭐⭐⭐4 - Bom</option>
                    <option>⭐⭐⭐⭐⭐5 - Excelente</option>
                </select>

                <textarea placeholder="Deixe seu comentario" name="mensagem" rows="4"></textarea>

                <button type="submit">Enviar Avaliação</button>
            </form>
            
            <p class="copy">© 2026 Hector Pizzaria</p>
        </div>
        
    </footer>
</body>

</html>