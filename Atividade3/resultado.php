<?php

require_once 'classe.php';

$conta = new ContaBancaria('Maria', 1000);

echo '<h2>Conta Bancaria Simples</h2>';
echo 'Titular: ' . $conta->getTitular() . '<br>';

$conta->depositar(200);
$conta->sacar(300);
$conta->sacar(2000);

$conta->mostrarSaldo();

