<?php

class ContaBancaria
{
	private string $titular;
	private float $saldo;

	public function __construct(string $titular, float $saldoInicial = 0)
	{
		$this->titular = $titular;
		$this->saldo = $saldoInicial;
	}

	public function getTitular(): string
	{
		return $this->titular;
	}

	public function depositar(float $valor): void
	{
		if ($valor > 0) {
			$this->saldo += $valor;
			echo 'Deposito realizado com sucesso.<br>';
			return;
		}

		echo 'Valor de deposito invalido.<br>';
	}

	public function sacar(float $valor): void
	{
		if ($valor <= 0) {
			echo 'Valor de saque invalido.<br>';
			return;
		}

		if ($valor <= $this->saldo) {
			$this->saldo -= $valor;
			echo 'Saque realizado com sucesso.<br>';
			return;
		}

		echo 'Saldo insuficiente.<br>';
	}

	public function mostrarSaldo(): void
	{
		$saldoFormatado = number_format($this->saldo, 2, ',', '.');
		echo 'Saldo atual: R$ ' . $saldoFormatado . '<br>';
	}
}

class Funcionario
{
	public string $nome;
	public float $salario;

	public function __construct(string $nome, float $salario)
	{
		$this->nome = $nome;
		$this->salario = $salario;
	}

	public function aplicarAumento(float $percentual): void
	{
		$this->salario += $this->salario * ($percentual / 100);
	}

	public function mostrarDados(): void
	{
		$salarioFormatado = number_format($this->salario, 2, ',', '.');
		echo 'Nome: ' . $this->nome . '<br>';
		echo 'Salário atual: R$ ' . $salarioFormatado . '<br>';
	}
}

