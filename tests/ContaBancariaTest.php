<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/ContaBancaria.php';

class ContaBancariaTest extends TestCase
{
    public function testDeposito()
    {
        $conta = new ContaBancaria("Teste", 100);
        $conta->depositar(50);
        $this->assertEquals(150, $conta->consultarSaldo());
    }

    public function testSaque()
    {
        $conta = new ContaBancaria("Teste", 100);
        $conta->sacar(40);
        $this->assertEquals(60, $conta->consultarSaldo());
    }

    public function testSaldoNegativo()
    {
        $conta = new ContaBancaria("Teste", 20);
        $conta->sacar(50);
        $this->assertEquals(-30, $conta->consultarSaldo());
    }

    public function testDepositoInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $conta = new ContaBancaria("Teste", 0);
        $conta->depositar(0);
    }

    public function testSaqueInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $conta = new ContaBancaria("Teste", 0);
        $conta->sacar(-10);
    }
}
