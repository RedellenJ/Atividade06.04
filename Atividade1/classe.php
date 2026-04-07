<?php

class Produto
{
	private string $nome;
	private float $preco;
	private int $quantidade;

	public function __construct(string $nome, float $preco, int $quantidade)
	{
		$this->nome = $nome;
		$this->preco = $preco;
		$this->quantidade = $quantidade;
	}

	public function mostrarDados(): void
	{
		echo "Nome: {$this->nome}<br>";
		echo "Preco: R$ " . number_format($this->preco, 2, ',', '.') . "<br>";
		echo "Quantidade: {$this->quantidade}<br>";
	}

	public function calcularValorEstoque(): float
	{
		return $this->preco * $this->quantidade;
	}
}

