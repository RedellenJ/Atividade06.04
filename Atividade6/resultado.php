<?php

require_once 'classe.php';

$pedido = new Pedido('Rafael', 'X-Burguer', 2, 18.00);
$pedido->mostrarResumo();
