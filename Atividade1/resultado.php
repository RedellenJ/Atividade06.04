<?php

require_once 'classe.php';

$produto = new Produto('Camiseta', 79.90, 25);

echo '<h2>Cadastro de Produto</h2>';
$produto->mostrarDados();
echo 'Valor total em estoque: R$ ' . number_format($produto->calcularValorEstoque(), 2, ',', '.');

