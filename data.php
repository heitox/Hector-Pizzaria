<?php 
$nomeLoja = "Pizzaria imunda";

$categorias = [
    'tradicional'=> 'Tradicional',
    'especial' => 'Especial',
    'suprema' => 'Suprema'
];

$produtos_bases =[
    [
        'id'=> 1,
        'nome'=> "pizza pepperoni",
        'categoria'=> 'tradicional',
        'preco'=> 49,99,
        'descricao curta'=> 'bom e picante',
        'descricao'=> 'pizza de pepperoni com o molho de tomate caseiro e mussarela',
        'imagem'=> 'endereco_da_imagem'
    ],
    [
        'id'=> 2,
        'nome'=> "pizza calabresa especial",
        'categoria'=> 'especial',
        'preco'=> 39,90,
        'descricao curta'=> 'mistura de sabores com o gosto classico de calabresa',
        'descricao'=> 'usamos queijo suiço com nosso molho caseiro juntamente com a calabresa e nossos tomates feito nas nossas fazendas',
        'imagem'=> 'endereco_da_imagem'
    ],
    [
        'id'=> 3,
        'nome'=> "pizza 4 queijos cremosa",
        'categoria'=> 'suprema',
        'preco'=> 41,90,
        'descricao curta'=> 'junção de queijos q derrete na boca',
        'descricao'=> 'queijo suiço, queijo prato, queijo de minas e queijo mussarela tudo junto em uma unica pizza',
        'imagem'=> 'endereco_da_imagem'
    ]
];

$login =[
    [
    'id'=> 1,
    'email'=> 'heitor@senai',
    'senai'=> 'heitorsenai' 
    ]
];

?>