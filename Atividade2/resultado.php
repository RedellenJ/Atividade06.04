<?php

require_once 'classe.php';

$aluno = new Aluno('Carlos', 8.0, 8.0);

echo '<h2>Controle de Aluno</h2>';
echo 'Aluno: ' . $aluno->getNome() . '<br>';
echo 'Media: ' . number_format($aluno->calcularMedia(), 1, ',', '.') . '<br>';
echo 'Situacao: ' . $aluno->verificarSituacao();

